(function () {
    'use strict';

    const searchInput = document.getElementById('course-search');
    const categorySelect = document.getElementById('course-category');
    const courseCards = Array.from(document.querySelectorAll('.course-card'));
    const noResults = document.getElementById('courses-no-results');
    const courseImages = document.querySelectorAll('.course-card img');

    courseImages.forEach(function (image) {
        image.addEventListener('error', function () {
            if (image.dataset.fallbackUsed !== 'true') {
                image.dataset.fallbackUsed = 'true';
                image.src = '../assets/courses/oop.jpg';
            }
        });
    });

    if (!searchInput || courseCards.length === 0) {
        return;
    }

    function filterCourses() {
        const searchTerm = searchInput.value.trim().toLocaleLowerCase();
        const selectedCategory = categorySelect ? categorySelect.value : 'all';
        let visibleCount = 0;

        courseCards.forEach(function (card) {
            const title = card.dataset.title || '';
            const category = (card.dataset.category || '').toLocaleLowerCase();
            const matchesTitle = title.includes(searchTerm);
            const matchesCategory = selectedCategory === 'all' || category === selectedCategory;
            const shouldShow = matchesTitle && matchesCategory;

            card.hidden = !shouldShow;
            if (shouldShow) {
                visibleCount += 1;
            }
        });

        if (noResults) {
            noResults.hidden = visibleCount !== 0;
        }
    }

    searchInput.addEventListener('input', filterCourses);
    if (categorySelect) {
        categorySelect.addEventListener('change', filterCourses);
    }
})();
