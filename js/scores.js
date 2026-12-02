/**
 * QuizBomb - Sistema de puntajes
 * Usa localStorage (funciona sin servidor).
 * Si existe un backend en /api/guardar.php, también intenta guardarlo allí.
 */

const SCORES_KEY = 'quizbomb_scores';

function getScores() {
    try {
        return JSON.parse(localStorage.getItem(SCORES_KEY) || '[]');
    } catch (e) {
        return [];
    }
}

function saveScore(nombre, categoria, puntaje, maximo = 20) {
    const scores = getScores();
    const entry = {
        id: Date.now() + Math.random().toString(36).slice(2, 8),
        nombre: (nombre || 'Anónimo').trim().substring(0, 50),
        categoria: categoria || 'General',
        puntaje: Number(puntaje) || 0,
        maximo: maximo,
        fecha: new Date().toISOString()
    };
    scores.push(entry);
    // Mantener solo los últimos 200 registros
    if (scores.length > 200) scores.splice(0, scores.length - 200);
    localStorage.setItem(SCORES_KEY, JSON.stringify(scores));

    // Intento opcional de enviar al backend PHP/MySQL
    try {
        fetch('api/guardar.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(entry)
        }).catch(() => {}); // silencioso si no hay servidor
    } catch (e) {}

    return entry;
}

function getRanking(categoria = null, limit = 50) {
    let scores = getScores();
    if (categoria && categoria !== 'todas') {
        scores = scores.filter(s => s.categoria === categoria);
    }
    scores.sort((a, b) => {
        if (b.puntaje !== a.puntaje) return b.puntaje - a.puntaje;
        return new Date(b.fecha) - new Date(a.fecha);
    });
    return scores.slice(0, limit);
}

function clearScores() {
    localStorage.removeItem(SCORES_KEY);
}

/** Formatea fecha legible */
function formatFecha(iso) {
    try {
        const d = new Date(iso);
        return d.toLocaleString('es-ES', {
            day: '2-digit', month: '2-digit', year: 'numeric',
            hour: '2-digit', minute: '2-digit'
        });
    } catch (e) {
        return iso;
    }
}

/**
 * Muestra el modal de guardar puntaje y lo guarda.
 * Llamar desde corregirTodo() después de calcular el total.
 */
function pedirNombreYGuardar(categoria, total, maximo = 20) {
    // Evitar guardar dos veces
    if (window.__scoreGuardado) return;
    window.__scoreGuardado = true;

    const nombre = prompt('¡Quiz terminado!\nIngresa tu nombre para guardar el puntaje:', '');
    if (nombre === null) return; // canceló

    const entry = saveScore(nombre, categoria, total, maximo);
    alert(`Puntaje guardado:\n${entry.nombre} — ${entry.puntaje}/${entry.maximo} en ${entry.categoria}`);
}
