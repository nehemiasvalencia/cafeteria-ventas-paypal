const emailInput = document.getElementById('inputEmail');
        const emailError = document.getElementById('emailError');

        emailInput.addEventListener('input', function () {
            const email = emailInput.value;
            const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

            if (!emailPattern.test(email)) {
                emailError.style.display = 'block';
                emailInput.classList.add('invalid');
            } else {
                emailError.style.display = 'none';
                emailInput.classList.remove('invalid');
            }
        });