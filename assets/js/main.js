/* Main JavaScript for HIMATI POLHAS Public Website */

// Theme Switcher Logic
function updateThemeIcons(theme) {
    const iconDesktop = document.getElementById('theme-icon');
    const iconMobile = document.getElementById('theme-icon-mobile');
    const iconText = theme === 'dark' ? 'light_mode' : 'dark_mode';
    if (iconDesktop) iconDesktop.innerText = iconText;
    if (iconMobile) iconMobile.innerText = iconText;
}

function toggleTheme() {
    const html = document.documentElement;
    if (html.classList.contains('dark')) {
        html.classList.remove('dark');
        localStorage.setItem('theme', 'light');
        updateThemeIcons('light');
    } else {
        html.classList.add('dark');
        localStorage.setItem('theme', 'dark');
        updateThemeIcons('dark');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const currentTheme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
    updateThemeIcons(currentTheme);
});

// Reveal elements on scroll
function reveal() {
    const reveals = document.querySelectorAll(".reveal");
    for (let i = 0; i < reveals.length; i++) {
        const windowHeight = window.innerHeight;
        const elementTop = reveals[i].getBoundingClientRect().top;
        const elementVisible = 120;
        if (elementTop < windowHeight - elementVisible) {
            reveals[i].classList.add("active");
        }
    }
}
window.addEventListener("scroll", reveal);
document.addEventListener("DOMContentLoaded", reveal);

// Dynamic Navbar Background Shadow
window.addEventListener('scroll', function() {
    const header = document.getElementById('top-nav');
    if (header) {
        if (window.scrollY > 30) {
            header.classList.add('shadow-md');
        } else {
            header.classList.remove('shadow-md');
        }
    }
});

// Mobile Menu Toggle
function toggleMenu() {
    const menu = document.getElementById('mobile-menu');
    const icon = document.getElementById('menu-icon');
    if (menu.classList.contains('hidden')) {
        menu.classList.remove('hidden');
        menu.classList.add('flex');
        if (icon) icon.innerText = 'close';
    } else {
        closeMenu();
    }
}

function closeMenu() {
    const menu = document.getElementById('mobile-menu');
    const icon = document.getElementById('menu-icon');
    if (menu) {
        menu.classList.add('hidden');
        menu.classList.remove('flex');
    }
    if (icon) icon.innerText = 'menu';
}

// Modal Controls
function openVoteModal(idPaslon = 0) {
    const modal = document.getElementById('vote-modal');
    const selectEl = document.getElementById('vote-select-paslon');
    if (selectEl && idPaslon > 0) {
        selectEl.value = idPaslon;
    }
    if (modal) modal.classList.remove('hidden');
}

function closeVoteModal() {
    const modal = document.getElementById('vote-modal');
    if (modal) modal.classList.add('hidden');
}

function openJoinModal() {
    const modal = document.getElementById('join-modal');
    if (modal) modal.classList.remove('hidden');
}

function closeJoinModal() {
    const modal = document.getElementById('join-modal');
    if (modal) modal.classList.add('hidden');
}

function openNewsModal(title, date, category, body) {
    const titleEl = document.getElementById('news-modal-title');
    const dateEl = document.getElementById('news-modal-date');
    const catEl = document.getElementById('news-modal-category');
    const bodyEl = document.getElementById('news-modal-body');
    const modal = document.getElementById('news-modal');

    if (titleEl) titleEl.innerText = title;
    if (dateEl) dateEl.innerText = date;
    if (catEl) catEl.innerText = category;
    if (bodyEl) bodyEl.innerText = body;
    if (modal) modal.classList.remove('hidden');
}

function closeNewsModal() {
    const modal = document.getElementById('news-modal');
    if (modal) modal.classList.add('hidden');
}

function openLightbox(src, caption) {
    const imgEl = document.getElementById('lightbox-img');
    const capEl = document.getElementById('lightbox-caption');
    const modal = document.getElementById('lightbox-modal');

    if (imgEl) imgEl.src = src;
    if (capEl) capEl.innerText = caption;
    if (modal) modal.classList.remove('hidden');
}

function closeLightbox() {
    const modal = document.getElementById('lightbox-modal');
    if (modal) modal.classList.add('hidden');
}

function scrollToTop() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function showToast(message) {
    const toast = document.getElementById('toast');
    const msgEl = document.getElementById('toast-message');
    if (msgEl) msgEl.innerText = message;
    if (toast) {
        toast.classList.remove('translate-y-36');
        toast.classList.add('translate-y-0');
        setTimeout(() => {
            toast.classList.remove('translate-y-0');
            toast.classList.add('translate-y-36');
        }, 4000);
    }
}

// Counter animation
document.addEventListener('DOMContentLoaded', () => {
    const counters = document.querySelectorAll('[data-count]');
    const speed = 150;

    const startCounters = () => {
        counters.forEach(counter => {
            const updateCount = () => {
                const target = +counter.getAttribute('data-count');
                const count = +counter.innerText.replace('+', '');
                const inc = target / speed;
                if (count < target) {
                    counter.innerText = Math.ceil(count + inc) + "+";
                    setTimeout(updateCount, 15);
                } else {
                    counter.innerText = target + "+";
                }
            };
            updateCount();
        });
    };

    const observer = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting) {
            startCounters();
            observer.disconnect();
        }
    }, { threshold: 0.5 });
    
    const statsSection = document.querySelector('.bg-zinc-950.text-white');
    if (statsSection && counters.length > 0) observer.observe(statsSection);
});

// Testimonial Carousel Logic
let currentTestimonialIndex = 0;
const totalTestimonials = 3;

function updateTestimonialSlider() {
    const track = document.getElementById('testimonial-track');
    if (track) track.style.transform = `translateX(-${currentTestimonialIndex * 100}%)`;
    
    const dotsContainer = document.getElementById('testimonial-dots');
    if (dotsContainer) {
        const dots = dotsContainer.children;
        for (let i = 0; i < dots.length; i++) {
            if (i === currentTestimonialIndex) {
                dots[i].classList.remove('bg-zinc-300', 'dark:bg-zinc-700');
                dots[i].classList.add('bg-orange-500', 'w-6');
            } else {
                dots[i].classList.remove('bg-orange-500', 'w-6');
                dots[i].classList.add('bg-zinc-300', 'dark:bg-zinc-700', 'w-3');
            }
        }
    }
}

function nextTestimonial() {
    currentTestimonialIndex = (currentTestimonialIndex + 1) % totalTestimonials;
    updateTestimonialSlider();
}

function prevTestimonial() {
    currentTestimonialIndex = (currentTestimonialIndex - 1 + totalTestimonials) % totalTestimonials;
    updateTestimonialSlider();
}

function goToTestimonial(index) {
    currentTestimonialIndex = index;
    updateTestimonialSlider();
}

// Static HTML Form Handlers
function handleContactSubmit(e) {
    e.preventDefault();
    showToast("Pesan Anda telah berhasil dikirim ke Pengurus HIMATI!");
    e.target.reset();
}

function handleJoinSubmit(e) {
    e.preventDefault();
    closeJoinModal();
    showToast("Pendaftaran Anda berhasil dikirim! Panitia akan segera menghubungi Anda.");
    e.target.reset();
}
