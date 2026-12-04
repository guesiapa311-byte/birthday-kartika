
// =================================
// UCAPAN
// =================================

function openWish(button) {
    const message = button.nextElementSibling;

    if (!message || message.classList.contains('show')) return;

    message.classList.add('show');

    button.innerHTML =
        '<span>💝</span><small>HADIAH TERBUKA</small>';

    button.disabled = true;
}


// =================================
// BUKA HADIAH
// =================================

function openGift() {
    const button = document.getElementById('giftButton');
    const message = document.getElementById('giftMessage');

    if (!button || !message || button.disabled) return;

    message.classList.add('show');

    button.innerHTML = `
        <span>💝</span>
        <small>HADIAH TERBUKA</small>
    `;

    button.disabled = true;

    launchConfetti();
}


// =================================
// MAKE A WISH
// =================================

function makeWish() {
    const candle = document.getElementById('candle');
    const button = document.getElementById('wishButton');
    const result = document.getElementById('wishResult');

    if (!result || !candle || !button || button.disabled) return;

    candle.classList.add('extinguished');

    result.textContent =
        '✨ Harapanmu sudah dikirim. Semoga satu per satu menjadi kenyataan! ❤️';

    button.textContent = '🎂 Lilin Sudah Ditiup!';
    button.disabled = true;

    launchConfetti();
}


// =================================
// KOMPATIBILITAS TIUP LILIN
// =================================

function blowCandle() {
    makeWish();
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
            button.textContent = '⏸️ Jeda Musik';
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
        '#d8b4e2',
        '#ffd6a5',
        '#ffc8dd'
    ];

    for (let i = 0; i < 35; i++) {

        const confetti = document.createElement('div');

        confetti.style.position = 'fixed';
        confetti.style.left = Math.random() * 100 + 'vw';
        confetti.style.top = '-15px';
        confetti.style.width = '8px';
        confetti.style.height = '12px';

        confetti.style.background =
            colors[Math.floor(Math.random() * colors.length)];

        confetti.style.borderRadius = '3px';
        confetti.style.zIndex = '9999';
        confetti.style.pointerEvents = 'none';

        document.body.appendChild(confetti);

        const duration = 2000 + Math.random() * 2000;
        const distance = 100 + Math.random() * window.innerHeight;

        confetti.animate(
            [
                {
                    transform: 'translateY(0) rotate(0deg)',
                    opacity: 1
                },
                {
                    transform: `translateY(${distance}px) rotate(720deg)`,
                    opacity: 0
                }
            ],
            {
                duration: duration,
                easing: 'ease-out'
            }
        );

        setTimeout(() => {
            confetti.remove();
        }, duration);
    }
}
