import '../scss/main.scss';
import { gsap } from 'gsap';

document.addEventListener('DOMContentLoaded', () => {
    gsap.from('body', {
        opacity: 0,
        duration: 0.5,
    });
});

const burger = document.querySelector('.site-header__burger');
const menu = document.querySelector('.site-header__links');

if (burger && menu) {
    burger.addEventListener('click', () => {
        burger.classList.toggle('is-open');
        menu.classList.toggle('is-open');
    });
}

/*document.addEventListener('DOMContentLoaded', () => {
    const mosaic = document.querySelector('.home-projects');
    const cards = document.querySelectorAll('.project-card');

    cards.forEach((card, index) => {
        const randomX = Math.floor(Math.random() * 500) - 250;
        const randomY = Math.floor(Math.random() * 400) - 200;
        const randomRotation = Math.floor(Math.random() * 40) - 20;

        card.style.setProperty('--start-x', `${randomX}px`);
        card.style.setProperty('--start-y', `${randomY}px`);
        card.style.setProperty('--start-rotate', `${randomRotation}deg`);
        card.style.setProperty('--delay', `${index * 35}ms`);
    });

    requestAnimationFrame(() => {
        requestAnimationFrame(() => {
            mosaic.classList.add('is-loaded');
        });
    });
});*/