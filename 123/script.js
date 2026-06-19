let slideIndex = 0;
const slides = document.querySelectorAll('.slide');
const track = document.querySelector('.slider-track');

function showSlide() {
    if (!track || !slides.length) {
        return;
    }
    track.style.transform = 'translateX(' + (-slideIndex * 100) + '%)';
}

function nextSlide() {
    if (!slides.length) {
        return;
    }
    slideIndex = (slideIndex + 1) % slides.length;
    showSlide();
}

function prevSlide() {
    if (!slides.length) {
        return;
    }
    slideIndex = (slideIndex - 1 + slides.length) % slides.length;
    showSlide();
}

if (slides.length) {
    showSlide();
    setInterval(nextSlide, 3000);
}

document.querySelectorAll('input[type="tel"]').forEach(function(input) {
    input.addEventListener('input', function() {
        let numbers = this.value.replace(/\D/g, '');

        if (numbers.length === 0) {
            this.value = '';
            return;
        }

        if (numbers[0] !== '7') {
            numbers = '7' + numbers;
        }

        let result = '+7';
        if (numbers.length > 1) {
            result += '(' + numbers.slice(1, 4);
        }
        if (numbers.length >= 4) {
            result += ')-' + numbers.slice(4, 7);
        }
        if (numbers.length >= 7) {
            result += '-' + numbers.slice(7, 9);
        }
        if (numbers.length >= 9) {
            result += '-' + numbers.slice(9, 11);
        }

        this.value = result.slice(0, 18);
    });
});

document.querySelectorAll('input[name="banquet_date"]').forEach(function(input) {
    input.addEventListener('input', function() {
        const digits = this.value.replace(/\D/g, '').slice(0, 8);
        let value = digits;

        if (digits.length > 4) {
            value = digits.slice(0, 2) + '.' + digits.slice(2, 4) + '.' + digits.slice(4);
        } else if (digits.length > 2) {
            value = digits.slice(0, 2) + '.' + digits.slice(2);
        }

        this.value = value;
    });
});
