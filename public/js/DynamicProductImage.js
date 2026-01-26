document.addEventListener('DOMContentLoaded', function () {
    function initializeProductCards() {
        const productCards = document.querySelectorAll('.product-card');

        productCards.forEach(card => {
            const images = card.querySelectorAll('.carousel-image');
            const indicators = card.querySelectorAll('.indicator');
            let currentImageIndex = 0;
            let imageSwitchTimer;

            if (images.length === 0) return;

            images.forEach((img, index) => {
                img.style.opacity = index === 0 ? '1' : '0';
                img.style.transition = 'opacity 0.5s ease-in-out';
                img.style.position = 'absolute';
                img.style.top = '0';
                img.style.left = '0';
                img.style.width = '100%';
                img.style.height = '100%';
            });

            function showNextImage() {
                images[currentImageIndex].style.opacity = '0';
                indicators[currentImageIndex].classList.remove('active');

                currentImageIndex = (currentImageIndex + 1) % images.length;

                images[currentImageIndex].style.opacity = '1';
                indicators[currentImageIndex].classList.add('active');
            }

            card.addEventListener('mouseenter', function () {
                if (images.length > 1) {
                    imageSwitchTimer = setInterval(showNextImage, 1000);
                }
            });

            card.addEventListener('mouseleave', function () {
                clearInterval(imageSwitchTimer);
                images.forEach((img, index) => img.style.opacity = index === 0 ? '1' : '0');
                indicators.forEach((indicator, index) => indicator.classList.toggle('active', index === 0));
            });
        });
    }

    initializeProductCards();

    const observer = new MutationObserver(() => {
        initializeProductCards();
    });

    observer.observe(document.querySelector('#product-list'), {
        childList: true,
        subtree: true
    });
});
