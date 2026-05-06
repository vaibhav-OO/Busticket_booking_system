document.addEventListener('DOMContentLoaded', () => {

    // Mouse Animation
    const cursor = document.createElement('div');
    cursor.classList.add('cursor');
    document.body.appendChild(cursor);

    document.addEventListener('mousemove', e => {
        cursor.style.left = e.clientX + 'px';
        cursor.style.top = e.clientY + 'px';
    });

    // Confirmation Popups
    const popupTriggers = document.querySelectorAll('.popup-trigger');
    const popups = document.querySelectorAll('.popup');

    popupTriggers.forEach(trigger => {
        trigger.addEventListener('click', () => {
            const popupId = trigger.dataset.popup;
            document.getElementById(popupId).classList.add('active');
        });
    });

    popups.forEach(popup => {
        popup.querySelector('.popup-close').addEventListener('click', () => {
            popup.classList.remove('active');
        });
    });

});
