// EduPlatform - JavaScript principal
// ============================================================
//  Ce fichier est chargé sur toutes les pages (via le layout main.php).
//  Il gère : thème clair/sombre, menu mobile, alertes, appels AJAX,
//  quiz interactif, progression des leçons et chargement d'images différé.
// ============================================================

// ---- Thème clair / sombre ----
// Récupère le bouton de bascule du thème et le thème sauvegardé dans localStorage.
const themeBtn  = document.querySelector('.theme-toggle');
const body      = document.body;
const savedTheme = localStorage.getItem('theme') || 'light'; // 'light' par défaut si rien n'est enregistré.
body.dataset.theme = savedTheme; // Applique le thème au chargement (attribut data-theme sur <body>).

themeBtn?.addEventListener('click', () => {
  const isDark = body.dataset.theme === 'dark'; // Est-on actuellement en mode sombre ?
  body.dataset.theme = isDark ? 'light' : 'dark'; // Inverse le thème.
  localStorage.setItem('theme', body.dataset.theme); // Mémorise le choix pour les prochaines visites.
  themeBtn.querySelector('i').className = isDark ? 'fas fa-moon' : 'fas fa-sun'; // Met à jour l'icône.
});

// Ajuste l'icône au chargement si le thème sombre était déjà actif.
if (savedTheme === 'dark' && themeBtn) {
  themeBtn.querySelector('i').className = 'fas fa-sun'; // Icône soleil = "passer en clair".
}

// ---- Menu mobile ----
// Bascule l'affichage des liens de navigation sur petit écran.
const mobileBtn = document.querySelector('.mobile-menu-btn');
const navLinks  = document.querySelector('.nav-links');
mobileBtn?.addEventListener('click', () => {
  navLinks?.classList.toggle('nav-open'); // Ajoute/retire la classe qui affiche le menu.
});

// ---- Alertes auto-effaçantes ----
// Les messages flash (succès, erreur…) disparaissent automatiquement après 4 secondes.
document.querySelectorAll('.alert').forEach(alert => {
  setTimeout(() => alert.style.opacity = '0', 4000);  // Début du fondu après 4s.
  setTimeout(() => alert.remove(), 4500);              // Suppression complète après 4.5s.
});

// ---- Fonction utilitaire AJAX ----
// Envoie une requête HTTP (GET ou POST) et renvoie la réponse JSON.
// Inclut automatiquement le token CSRF et l'en-tête XMLHttpRequest.
async function api(url, method = 'GET', data = null) {
  const opts = {
    method,
    headers: {
      'X-Requested-With': 'XMLHttpRequest',                                                        // Identifie la requête comme AJAX côté serveur.
      'X-CSRF-Token': document.querySelector('meta[name=csrf-token]')?.content || '', // Token CSRF lu dans la balise <meta>.
    }
  };
  if (data) {
    opts.headers['Content-Type'] = 'application/json';
    opts.body = JSON.stringify(data); // Corps de la requête POST au format JSON.
  }
  const res = await fetch(url, opts); // Envoie la requête.
  return res.json();                  // Décode et renvoie la réponse JSON.
}

// ---- Boîtes de confirmation ----
// Ajoute un dialog "Êtes-vous sûr ?" sur tout élément avec data-confirm="message".
document.querySelectorAll('[data-confirm]').forEach(el => {
  el.addEventListener('click', e => {
    if (!confirm(el.dataset.confirm)) e.preventDefault(); // Annule l'action si l'utilisateur clique "Non".
  });
});

// ---- Recherche en direct (debounce) ----
// Évite d'envoyer une requête à chaque frappe en attendant 300ms d'inactivité.
function debounce(fn, ms = 300) {
  let t;
  return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), ms); }; // Réinitialise le timer à chaque appel.
}

const searchInput = document.querySelector('#live-search');
if (searchInput) {
  const debouncedSearch = debounce(async (query) => {
    if (query.length < 2) return; // N'envoie pas de requête pour moins de 2 caractères.
    const res = await fetch(`/courses?search=${encodeURIComponent(query)}&ajax=1`);
    // Mise à jour des résultats (à implémenter selon le besoin).
  });
  searchInput.addEventListener('input', e => debouncedSearch(e.target.value));
}

// ---- Quiz interactif ----
// Gère la sélection des réponses et la soumission du formulaire de quiz.
const quizForm = document.querySelector('#quiz-form');
if (quizForm) {

  // Gestion du clic sur une option de réponse.
  quizForm.querySelectorAll('.quiz-option').forEach(opt => {
    opt.addEventListener('click', () => {
      const qId  = opt.dataset.question; // Id de la question concernée.
      const type = opt.dataset.type;     // Type : 'single', 'true_false' (une seule réponse) ou 'multiple'.

      if (type === 'single' || type === 'true_false') {
        // Pour les types à réponse unique, désélectionne toutes les options de la même question.
        quizForm.querySelectorAll(`[data-question="${qId}"]`).forEach(o => o.classList.remove('selected'));
        opt.querySelector('input').checked = true; // Coche le radio bouton.
      }
      opt.classList.toggle('selected'); // Ajoute/retire la classe de mise en évidence visuelle.
    });
  });

  // Soumission du quiz via AJAX (sans rechargement de page).
  quizForm.addEventListener('submit', async (e) => {
    e.preventDefault(); // Empêche le rechargement de page (comportement par défaut du formulaire).

    const btn = quizForm.querySelector('[type=submit]');
    btn.disabled  = true;                     // Désactive le bouton pour éviter le double-clic.
    btn.textContent = 'Correction en cours...'; // Feedback visuel pendant le traitement.

    const formData = new FormData(quizForm); // Collecte toutes les valeurs du formulaire (y compris les cases cochées).
    const res      = await fetch('/student/quiz/submit', { method: 'POST', body: formData });
    const data     = await res.json();

    if (data.success) {
      showQuizResult(data.result); // Affiche le résultat (score, réussi/échoué).
    } else {
      alert('Erreur lors de la soumission du quiz');
      btn.disabled = false; // Réactive le bouton en cas d'erreur.
    }
  });
}

// Affiche le résultat du quiz dans le bloc #quiz-result et masque les questions.
function showQuizResult(result) {
  const container = document.querySelector('#quiz-result');
  if (!container) return;

  // Génère le HTML du résultat avec le score et le statut réussi/échoué.
  container.innerHTML = `
    <div class="card card-body text-center">
      <div style="font-size:3rem;margin-bottom:16px">${result.passed ? '🎉' : '😔'}</div>
      <h2 style="font-size:2rem;font-weight:800;margin-bottom:8px">${result.score}%</h2>
      <p>${result.earned}/${result.total} points</p>
      <div class="badge ${result.passed ? 'badge-success' : 'badge-danger'}" style="margin:16px auto;font-size:.9rem">
        ${result.passed ? 'Réussi !' : 'Échoué'}
      </div>
      <button onclick="location.reload()" class="btn btn-primary btn-lg" style="margin-top:16px">Voir les corrections</button>
    </div>
  `;

  document.querySelector('#quiz-questions').style.display = 'none'; // Cache le formulaire de questions.
  container.style.display = 'block';                                 // Affiche le bloc de résultat.
}

// ---- Marquer une leçon comme terminée ----
// Bouton "Terminer la leçon" dans le lecteur de cours (appel AJAX).
const markBtn = document.querySelector('#mark-complete');
if (markBtn) {
  markBtn.addEventListener('click', async () => {
    const data = {
      enrollment_id: markBtn.dataset.enrollment, // Id de l'inscription (passé via data-enrollment).
      lesson_id:     markBtn.dataset.lesson,     // Id de la leçon courante (passé via data-lesson).
      _csrf: document.querySelector('[name=_csrf]')?.value, // Token CSRF du formulaire caché.
    };

    const res = await api('/student/mark-lesson', 'POST', data); // Envoi au serveur.

    if (res.success) {
      markBtn.textContent = '✓ Terminé';       // Feedback visuel.
      markBtn.disabled    = true;              // Évite de cliquer plusieurs fois.
      markBtn.classList.add('btn-success');    // Change la couleur du bouton.

      // Met à jour la barre de progression affichée dans la sidebar.
      const bar = document.querySelector('#progress-bar');
      if (bar) bar.style.width = res.progress + '%'; // Largeur en % (CSS transition animée).

      const pct = document.querySelector('#progress-pct');
      if (pct) pct.textContent = res.progress + '%'; // Affiche le chiffre.
    }
  });
}

// ---- Chargement différé des images (lazy load) ----
// Les images avec data-src="..." ne chargent que lorsqu'elles entrent dans la zone visible.
// Améliore le temps de chargement initial de la page.
if ('IntersectionObserver' in window) { // Vérifie que l'API est supportée par le navigateur.
  const images = document.querySelectorAll('img[data-src]'); // Sélectionne les images en attente.
  const io     = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {               // L'image est visible dans le viewport ?
        e.target.src = e.target.dataset.src; // Déclenche le chargement réel.
        io.unobserve(e.target);             // On arrête d'observer cette image (déjà chargée).
      }
    });
  });
  images.forEach(img => io.observe(img)); // Commence à surveiller chaque image.
}
