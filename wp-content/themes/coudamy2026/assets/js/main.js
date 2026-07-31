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