const bar = document.getElementById('bar');
const close = document.getElementById('close');
const nav = document.getElementById('navbar');

if (bar) {
    bar.addEventListener('click', () => {
        nav.classList.add('active');
    });
}

if (close) {
    close.addEventListener('click', () => {
        nav.classList.remove('active');
    });
}

// Show/hide FAQ (only one open at a time)
const faqs = document.querySelectorAll('.faq');

faqs.forEach(faq => {
    faq.addEventListener('click', () => {
        // Close all other FAQs
        faqs.forEach(item => {
            if (item !== faq) {
                item.classList.remove('open');
                const icon = item.querySelector('.faq__icon i');
                if (icon) icon.className = 'uil uil-plus';
            }
        });

        // Toggle current FAQ
        faq.classList.toggle('open');

        // Toggle icon for current FAQ
        const icon = faq.querySelector('.faq__icon i');
        if (faq.classList.contains('open')) {
            if (icon) icon.className = 'uil uil-minus';
        } else {
            if (icon) icon.className = 'uil uil-plus';
        }
    });
});
