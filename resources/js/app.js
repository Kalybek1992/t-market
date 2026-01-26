
document.addEventListener('DOMContentLoaded', function () {
    // Выбираем все изображения с классом product-image
    const images = document.querySelectorAll('.product-image');

    images.forEach(image => {
        // Добавляем обработчики событий
        image.addEventListener('mouseover', () => {
            image.style.transform = 'scale(1.05)'; // Увеличение на 5%
            image.style.transition = 'transform 0.3s'; // Плавность анимации
        });

        image.addEventListener('mouseout', () => {
            image.style.transform = 'scale(1)'; // Возвращение к оригинальному размеру
        });
    });
});
