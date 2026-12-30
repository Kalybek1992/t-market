(() => {
    const form = document.querySelector('[data-seller-form]');
    if (!form) return;

    const category = form.querySelector('[data-seller-category]');
    const subcategory = form.querySelector('[data-seller-subcategory]');
    const type = form.querySelector('[data-seller-type]');
    const updateTypes = () => {
        if (!type) return;
        const subcategoryId = subcategory?.value || '';
        Array.from(type.options).forEach((option) => {
            if (!option.dataset.subcategory) return;
            option.hidden = subcategoryId === '' || option.dataset.subcategory !== subcategoryId;
        });
        const selected = type.selectedOptions[0];
        if (selected?.dataset.subcategory && selected.dataset.subcategory !== subcategoryId) {
            type.value = '0';
        }
    };
    const updateSubcategories = () => {
        if (!category || !subcategory) {
            updateTypes();
            return;
        }
        const categoryId = category.value;
        Array.from(subcategory.options).forEach((option) => {
            if (!option.dataset.category) return;
            option.hidden = categoryId === '' || option.dataset.category !== categoryId;
        });
        const selected = subcategory.selectedOptions[0];
        if (selected?.dataset.category && selected.dataset.category !== categoryId) {
            subcategory.value = '';
        }
        updateTypes();
    };

    category?.addEventListener('change', updateSubcategories);
    subcategory?.addEventListener('change', updateTypes);
    updateSubcategories();

    const files = form.querySelector('[data-seller-files]');
    const fileLabel = form.querySelector('[data-seller-files-label]');
    const preview = form.querySelector('[data-seller-preview]');
    let previewUrls = [];
    const russianPhotoCount = (count) => {
        const lastTwo = count % 100;
        const last = count % 10;
        if (lastTwo >= 11 && lastTwo <= 14) return `${count} фотографий выбрано`;
        if (last === 1) return `${count} фотография выбрана`;
        if (last >= 2 && last <= 4) return `${count} фотографии выбраны`;
        return `${count} фотографий выбрано`;
    };
    files?.addEventListener('change', () => {
        const selectedFiles = Array.from(files.files || []);
        const count = selectedFiles.length;
        if (fileLabel) {
            fileLabel.textContent = count ? russianPhotoCount(count) : 'Выбрать фотографии';
        }
        previewUrls.forEach((url) => URL.revokeObjectURL(url));
        previewUrls = [];
        if (!preview) return;
        preview.replaceChildren();
        preview.hidden = count === 0;
        selectedFiles.forEach((file) => {
            if (!file.type.startsWith('image/')) return;
            const url = URL.createObjectURL(file);
            previewUrls.push(url);
            const item = document.createElement('figure');
            item.className = 'tm-seller-selected-image';
            const image = document.createElement('img');
            image.src = url;
            image.alt = `Предпросмотр: ${file.name}`;
            image.loading = 'lazy';
            const caption = document.createElement('figcaption');
            caption.textContent = file.name;
            item.append(image, caption);
            preview.append(item);
        });
    });

    window.addEventListener('pagehide', () => previewUrls.forEach((url) => URL.revokeObjectURL(url)), { once: true });
})();
