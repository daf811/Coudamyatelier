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
//anim 1
/*document.addEventListener('DOMContentLoaded', () => {
    const mosaic = document.querySelector('.home-projects');
    const cards = document.querySelectorAll('.project-card');

    cards.forEach((card, index) => {
        const randomX = Math.floor(Math.random() * 2000) - 1530;
        const randomY = Math.floor(Math.random() * 1700) - 1350;
        const randomRotation = Math.floor(Math.random() * 80) - 60;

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

//anim2
window.addEventListener('load', () => {
    const cards = document.querySelectorAll('.project-card');

    cards.forEach((card) => {
        const rect = card.getBoundingClientRect();

        const randomX =
            Math.random() * (window.innerWidth - rect.width);

        const randomY =
            120 + Math.random() * Math.max(
                100,
                window.innerHeight - rect.height - 160
            );

        const translateX = randomX - rect.left;
        const translateY = randomY - rect.top;

        const rotation = (Math.random() - 0.5) * 100;
        const scale = 0.8 + Math.random() * 0.35;

        const animation = card.animate(
            [
                {
                    transform: `
                        translate(${translateX}px, ${translateY}px)
                        rotate(${rotation}deg)
                        scale(${scale})
                    `,
                    opacity: 1
                },
                {
                    transform: 'translate(0, 0) rotate(0deg) scale(1)',
                    opacity: 1
                }
            ],
            {
                duration: 1400,
                delay: Math.random() * 250,
                easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
                fill: 'both'
            }
        );

        animation.addEventListener('finish', () => {
            card.style.transform = 'translate(0, 0) rotate(0deg) scale(1)';
            card.style.opacity = '1';
        });
    });
});