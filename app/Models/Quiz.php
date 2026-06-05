<?php
// app/Models/Quiz.php
// ============================================================
//  MODÈLE QUIZ
//  Gère la table "quizzes" et les tables associées :
//  questions, answers (choix), quiz_results.
//  Un quiz contient des questions ; chaque question a plusieurs réponses
//  dont certaines sont correctes (is_correct = 1).
// ============================================================

namespace App\Models;
use App\Core\Model;

class Quiz extends Model
{
    protected string $table = 'quizzes'; // Nom de la table en base de données.

    // Renvoie un quiz complet avec ses questions ET les choix de réponse de chaque question.
    // Structure : quiz + questions: [ { ...question, answers: [...] } ]
    public function getWithQuestions(int $quizId): ?array
    {
        $quiz = $this->find($quizId); // Récupère les infos de base du quiz.
        if (!$quiz) return null;      // Quiz introuvable → renvoie null.

        // Récupère les questions triées par ordre d'affichage.
        $questions = $this->db->fetchAll(
            "SELECT * FROM questions WHERE quiz_id = ? ORDER BY sort_order",
            [$quizId]
        );

        foreach ($questions as &$q) {
            // Pour chaque question, charge ses choix de réponse triés.
            $q['answers'] = $this->db->fetchAll(
                "SELECT * FROM answers WHERE question_id = ? ORDER BY sort_order",
                [$q['id']]
            );
        }

        $quiz['questions'] = $questions; // Imbrique les questions dans le quiz.
        return $quiz;
    }

    // Corrige les réponses de l'étudiant et enregistre le résultat en base.
    // $userAnswers = tableau [question_id => [answer_id, ...], ...] (envoyé par le formulaire).
    // Renvoie un tableau avec le score, si l'étudiant a réussi, et le détail par question.
    public function submitResult(int $studentId, int $quizId, array $userAnswers): array
    {
        $quiz    = $this->getWithQuestions($quizId); // Charge le quiz avec les bonnes réponses.
        $earned  = 0;   // Points gagnés par l'étudiant.
        $total   = 0;   // Points maximum possible.
        $results = [];  // Détail question par question.

        foreach ($quiz['questions'] as $q) {
            $total += $q['points']; // Ajoute les points de cette question au total possible.

            // Trouve les ids des réponses correctes parmi les choix.
            $correct    = array_filter($q['answers'], fn($a) => $a['is_correct']);
            $correctIds = array_column($correct, 'id'); // Liste des ids corrects.

            // Récupère les réponses données par l'étudiant pour cette question.
            $given = (array)($userAnswers[$q['id']] ?? []);

            // La réponse est correcte si l'étudiant a coché exactement les bons ids (ni plus, ni moins).
            $isCorrect = !array_diff($correctIds, $given) && !array_diff($given, $correctIds);
            if ($isCorrect) $earned += $q['points']; // Ajoute les points si correct.

            $results[] = [
                'question_id'    => $q['id'],
                'correct'        => $isCorrect,
                'correct_answers' => $correctIds, // Pour afficher la correction.
                'given'          => $given,        // Ce que l'étudiant a répondu.
            ];
        }

        // Calcule le score en pourcentage (0–100).
        $score  = $total > 0 ? round(($earned / $total) * 100, 2) : 0;
        $passed = $score >= $quiz['passing_score']; // A-t-il atteint le score minimum de réussite ?

        // Enregistre le résultat en base (avec le détail en JSON pour la correction).
        $this->db->query(
            "INSERT INTO quiz_results (student_id, quiz_id, score, total_points, earned_points, passed, answers_data) VALUES (?, ?, ?, ?, ?, ?, ?)",
            [$studentId, $quizId, $score, $total, $earned, $passed, json_encode($results)]
        );

        return [
            'score'   => $score,    // Ex : 75.00 (%)
            'passed'  => $passed,   // true/false
            'earned'  => $earned,   // Points gagnés.
            'total'   => $total,    // Points maximum.
            'results' => $results,  // Détail par question.
        ];
    }

    // Renvoie tous les passages précédents d'un étudiant sur un quiz (du plus récent au plus ancien).
    // Utilisé pour afficher l'historique et proposer de rejouer.
    public function getStudentResults(int $studentId, int $quizId): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM quiz_results WHERE student_id = ? AND quiz_id = ? ORDER BY attempted_at DESC",
            [$studentId, $quizId]
        );
    }
}
