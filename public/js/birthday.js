
// =================================
// UCAPAN
// =================================

function openWish(button) {
    const modal = document.getElementById('wishModal');

    if (!modal || !button) return;

    const title = document.getElementById('modalTitle');
    const message = document.getElementById('modalMessage');

    if (title) {
        title.textContent = button.dataset.title || 'Ucapan Spesial';
    }

    if (message) {
        message.textContent = button.dataset.message || '';
    }

    modal.classList.add('show');
}

function closeWish() {
    const modal = document.getElementById('wishModal');

    if (modal) {
        modal.classList.remove('show');
    }
}


// =================================
// KOTAK HADIAH
// =================================

function openGift() {
    const message = document.getElementById('giftMessage');
    const button = document.getElementById('giftButton');

    if (!message || !button) return;

    message.classList.add('show');

    button.innerHTML =
        '<span>🎁</span><small>HADIAH TERBUKA</small>';

    button.disabled = true;

    launchConfetti();
}


// =================================
// MAKE A WISH
// =================================

function makeWish() {
    const result = document.getElementById('wishResult');
    const candle = document.getElementById('candle');
    const button = document.getElementById('wishButton');

    if (candle) {
        candle.classList.add('extinguished');
    }

    if (result) {
        result.textContent =
            '✨ Harapanmu sudah dikirim. Semoga satu per satu menjadi kenyataan!';
    }

    if (button) {
        button.textContent = 'Wish Sent! ♡';
        button.disabled = true;
    }

    launchConfetti();
}


// =================================
// TIUP LILIN - HALAMAN WISH
// =================================

function blowCandle() {
    const candle = document.getElementById('candle');
    const button = document.getElementById('blowButton');

    if (!candle || !button || button.disabled) return;

    candle.classList.add('extinguished');

    button.textContent = '💗 Lilin Sudah Ditiup!';
    button.disabled = true;

    if (typeof showWish === 'function') {
        showWish();
    }

    launchConfetti();
}


// =================================
// TAMPILKAN HARAPAN
// =================================

function showWish() {
    const message = document.getElementById('wishMessage');

    if (message) {
        message.classList.add('show');
    }
}


// =================================
// MUSIK
// =================================

function toggleMusic() {
    const music = document.getElementById('birthdayMusic');
    const button = document.getElementById('musicButton');

    if (!music || !button) return;

    if (music.paused) {
        music.play().then(() => {
            button.textContent = '⏸ Matikan Musik';
        }).catch(() => {
            button.textContent = 'Musik tidak tersedia';
        });
    } else {
        music.pause();
        button.textContent = '🎵 Putar Musik';
    }
}


// =================================
// CONFETTI
// =================================

function launchConfetti() {
    const colors = [
        '#f4a7c5',
        '#d8b8f5',
        '#ffe49a',
        '#a8d9c0',
        '#f6c4ad'
    ];

    for (let i = 0; i < 70; i++) {
        const piece = document.createElement('div');

        piece.className = 'confetti';

        piece.style.left = Math.random() * 100 + 'vw';

        piece.style.background =
            colors[Math.floor(Math.random() * colors.length)];

        piece.style.animationDuration =
            (2 + Math.random() * 3) + 's';

        piece.style.animationDelay =
            Math.random() * 0.8 + 's';

        document.body.appendChild(piece);

        setTimeout(() => {
            piece.remove();
        }, 5500);
    }
}


// =================================
// MODAL KEYBOARD
// =================================

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeWish();
    }
});


// =================================
// MODAL BACKGROUND
// =================================

document.addEventListener('click', function(event) {
    const modal = document.getElementById('wishModal');

    if (modal && event.target === modal) {
        closeWish();
    }
});
