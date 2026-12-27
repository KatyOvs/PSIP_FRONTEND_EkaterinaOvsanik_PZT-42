'use strict';

/*
   ЗАДАНИЕ 1. Получение данных из полей пользовательских форм
  */

const surveyForm = document.getElementById('surveyForm');
const output = document.getElementById('output');

/**
 * Извлекает все данные из формы и возвращает объект.
 */
function getFormData() {
    const data = {};

    // Текстовые поля
    data.fullName = surveyForm.fullName.value.trim();
    data.email = surveyForm.email.value.trim();
    data.age = surveyForm.age.value;

    // Переключатели (radio) — выбранный value
    const genderChecked = surveyForm.querySelector('input[name="gender"]:checked');
    data.gender = genderChecked ? genderChecked.value : 'не выбран';

    // Флажки (checkbox) — массив выбранных значений
    data.languages = Array.from(
        surveyForm.querySelectorAll('input[name="lang"]:checked')
    ).map(cb => cb.value);

    // Список (select)
    data.city = surveyForm.city.value;
    data.cityText = surveyForm.city.options[surveyForm.city.selectedIndex].text;

    // Textarea
    data.about = surveyForm.about.value.trim();

    return data;
}

/**
 * Выводит данные на страницу.
 */
function renderFormData(data) {
    output.classList.remove('error');
    output.classList.add('success');
    output.innerHTML =
        '<strong>Полученные данные:</strong><br>' +
        'ФИО: ' + (data.fullName || '—') + '<br>' +
        'E-mail: ' + (data.email || '—') + '<br>' +
        'Возраст: ' + (data.age || '—') + '<br>' +
        'Пол: ' + data.gender + '<br>' +
        'Языки: ' + (data.languages.length ? data.languages.join(', ') : 'не выбрано') + '<br>' +
        'Город: ' + data.cityText + ' (' + data.city + ')<br>' +
        'О себе: ' + (data.about || '—');

    console.log('Данные формы:', data);
}

// Кнопка «Получить данные»
document.getElementById('btnGetData').addEventListener('click', () => {
    const data = getFormData();
    renderFormData(data);
});

// Отправка формы
surveyForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const data = getFormData();
    renderFormData(data);
    // Диалоговое окно, как требует задание
    alert('Данные отправлены!\nФИО: ' + data.fullName +
          '\nE-mail: ' + data.email +
          '\nПол: ' + data.gender);
});


/* 
   ЗАДАНИЕ 2. Валидация формы 3 способами
   */

const validationForm = document.getElementById('validationForm');
const validationOutput = document.getElementById('validationOutput');

/*  Способ 1: HTML5-атрибуты 
   Проверка через встроенный API form.checkValidity() / element.validity */
function validateHTML5() {
    const errors = [];

    // checkValidity() проверяет все атрибуты (required, pattern, min/max и т.д.)
    const fields = validationForm.querySelectorAll('input');
    fields.forEach(field => {
        if (!field.checkValidity()) {
            errors.push(field.id + ': ' + field.validationMessage);
            field.classList.add('invalid');
        } else {
            field.classList.remove('invalid');
        }
    });

    return errors;
}

/*  Способ 2: JS-проверки (пустое поле, формат, наличие символов)  */
function validateJS() {
    const errors = [];
    const name = document.getElementById('vName');
    const phone = document.getElementById('vPhone');
    const email = document.getElementById('vEmail');
    const password = document.getElementById('vPassword');
    const confirm = document.getElementById('vConfirm');

    // Проверка на пустое поле + длина
    if (name.value.trim() === '') {
        errors.push('Имя: поле не может быть пустым');
        name.classList.add('invalid');
    } else if (name.value.trim().length < 2) {
        errors.push('Имя: минимум 2 символа');
        name.classList.add('invalid');
    } else {
        name.classList.remove('invalid');
    }

    // Проверка наличия определённых символов 
    if (!phone.value.startsWith('+375')) {
        errors.push('Телефон: должен начинаться с +375');
        phone.classList.add('invalid');
    } else {
        phone.classList.remove('invalid');
    }

    // Проверка формата e-mail (наличие @ и точки)
    if (!email.value.includes('@') || !email.value.includes('.')) {
        errors.push('E-mail: некорректный формат (нет @ или точки)');
        email.classList.add('invalid');
    } else {
        email.classList.remove('invalid');
    }

    // Пароль: наличие буквы и цифры
    const hasLetter = /[A-Za-zА-Яа-я]/.test(password.value);
    const hasDigit = /\d/.test(password.value);
    if (password.value.length < 8) {
        errors.push('Пароль: минимум 8 символов');
        password.classList.add('invalid');
    } else if (!hasLetter || !hasDigit) {
        errors.push('Пароль: должен содержать букву и цифру');
        password.classList.add('invalid');
    } else {
        password.classList.remove('invalid');
    }

    // Совпадение паролей
    if (password.value !== confirm.value) {
        errors.push('Пароли не совпадают');
        confirm.classList.add('invalid');
    } else {
        confirm.classList.remove('invalid');
    }

    return errors;
}

/*  Способ 3: регулярные выражения  */
function validateRegex() {
    const errors = [];

    // Имя: только буквы (рус/лат), пробел, дефис; 2–30 символов
    const nameRegex = /^[A-Za-zА-Яа-яЁё\s-]{2,30}$/;
    // Телефон: +375-XX-XXX-XX-XX
    const phoneRegex = /^\+375-\d{2}-\d{3}-\d{2}-\d{2}$/;
    // E-mail
    const emailRegex = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;
    // Пароль: минимум 8 символов, хотя бы одна буква и одна цифра
    const passwordRegex = /^(?=.*[A-Za-zА-Яа-я])(?=.*\d).{8,}$/;

    const name = document.getElementById('vName');
    const phone = document.getElementById('vPhone');
    const email = document.getElementById('vEmail');
    const password = document.getElementById('vPassword');

    if (!nameRegex.test(name.value)) {
        errors.push('Имя: не соответствует шаблону (только буквы, 2–30 символов)');
        name.classList.add('invalid');
    } else name.classList.remove('invalid');

    if (!phoneRegex.test(phone.value)) {
        errors.push('Телефон: не соответствует формату +375-XX-XXX-XX-XX');
        phone.classList.add('invalid');
    } else phone.classList.remove('invalid');

    if (!emailRegex.test(email.value)) {
        errors.push('E-mail: не соответствует формату');
        email.classList.add('invalid');
    } else email.classList.remove('invalid');

    if (!passwordRegex.test(password.value)) {
        errors.push('Пароль: минимум 8 символов, буква + цифра');
        password.classList.add('invalid');
    } else password.classList.remove('invalid');

    return errors;
}

/* Подсказки при вводе (живая валидация через регулярки) */
function setupLiveHints() {
    const emailRegex = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;
    const phoneRegex = /^\+375-\d{2}-\d{3}-\d{2}-\d{2}$/;

    const email = document.getElementById('vEmail');
    const hintEmail = document.getElementById('hintEmail');
    email.addEventListener('input', () => {
        if (email.value === '') { hintEmail.textContent = ''; return; }
        if (emailRegex.test(email.value)) {
            hintEmail.textContent = '✓ корректный e-mail';
            hintEmail.className = 'hint success';
        } else {
            hintEmail.textContent = '✗ некорректный e-mail';
            hintEmail.className = 'hint error';
        }
    });

    const phone = document.getElementById('vPhone');
    const hintPhone = document.getElementById('hintPhone');
    phone.addEventListener('input', () => {
        if (phone.value === '') { hintPhone.textContent = ''; return; }
        if (phoneRegex.test(phone.value)) {
            hintPhone.textContent = '✓ корректный телефон';
            hintPhone.className = 'hint success';
        } else {
            hintPhone.textContent = '✗ формат: +7-XXX-XXX-XX-XX';
            hintPhone.className = 'hint error';
        }
    });
}
setupLiveHints();

// Кнопка проверки формы
document.getElementById('btnValidate').addEventListener('click', (e) => {
    e.preventDefault();
    validationOutput.classList.remove('error', 'success');
    validationOutput.innerHTML = '';

    const errorsHTML5 = validateHTML5();
    const errorsJS = validateJS();
    const errorsRegex = validateRegex();

    let result = '';

    result += '<strong>Способ 1 — HTML5-атрибуты:</strong><br>';
    result += errorsHTML5.length
        ? errorsHTML5.map(e => '• ' + e).join('<br>')
        : '✓ Все поля прошли проверку HTML5';

    result += '<br><br><strong>Способ 2 — JS-проверки:</strong><br>';
    result += errorsJS.length
        ? errorsJS.map(e => '• ' + e).join('<br>')
        : '✓ Все проверки JS пройдены';

    result += '<br><br><strong>Способ 3 — Регулярные выражения:</strong><br>';
    result += errorsRegex.length
        ? errorsRegex.map(e => '• ' + e).join('<br>')
        : '✓ Все регулярные выражения пройдены';

    const totalErrors = errorsHTML5.length + errorsJS.length + errorsRegex.length;
    validationOutput.classList.add(totalErrors ? 'error' : 'success');
    validationOutput.innerHTML = result;

    if (totalErrors === 0) {
        alert('Форма успешно прошла все 3 вида валидации!');
    }
});


/* 
   ЗАДАНИЕ 3. Объект RegExp и регулярные выражения
    */

const regexInput = document.getElementById('regexInput');
const regexPattern = document.getElementById('regexPattern');
const regexFlags = document.getElementById('regexFlags');
const regexOutput = document.getElementById('regexOutput');

/**
 * Создаёт RegExp из полей ввода.
 */
function buildRegex() {
    try {
        return new RegExp(regexPattern.value, regexFlags.value);
    } catch (err) {
        regexOutput.classList.add('error');
        regexOutput.textContent = 'Ошибка в регулярном выражении: ' + err.message;
        return null;
    }
}

function showRegexResult(text) {
    regexOutput.classList.remove('error');
    regexOutput.classList.add('success');
    regexOutput.innerHTML = text;
}

//  test() : возвращает true/false 
document.getElementById('btnTest').addEventListener('click', () => {
    const re = buildRegex();
    if (!re) return;
    const result = re.test(regexInput.value);
    showRegexResult(
        '<strong>test()</strong> — проверяет, есть ли совпадение.<br>' +
        'Результат: <code>' + result + '</code>'
    );
});

//  exec() : возвращает массив совпадений + группы
document.getElementById('btnExec').addEventListener('click', () => {
    const re = buildRegex();
    if (!re) return;

    // Для exec() с флагом g нужно перебирать по циклу
    const source = regexInput.value;
    const matches = [];
    let m;
    if (re.global) {
        while ((m = re.exec(source)) !== null) {
            matches.push({
                match: m[0],
                index: m.index,
                groups: m.slice(1)
            });
        }
    } else {
        m = re.exec(source);
        if (m) {
            matches.push({
                match: m[0],
                index: m.index,
                groups: m.slice(1)
            });
        }
    }

    if (!matches.length) {
        showRegexResult('<strong>exec()</strong> — совпадений не найдено.');
        return;
    }

    let html = '<strong>exec()</strong> — найдено совпадений: ' + matches.length + '<br>';
    matches.forEach((item, i) => {
        html += (i + 1) + '. «' + item.match + '» (позиция ' + item.index + ')';
        if (item.groups.length) {
            html += ' → группы: ' + JSON.stringify(item.groups);
        }
        html += '<br>';
    });
    showRegexResult(html);
});

//  match() : метод строки 
document.getElementById('btnMatch').addEventListener('click', () => {
    const re = buildRegex();
    if (!re) return;

    const result = regexInput.value.match(re);
    if (!result) {
        showRegexResult('<strong>match()</strong> — совпадений нет.');
        return;
    }
    showRegexResult(
        '<strong>match()</strong> — результат:<br>' +
        '<code>' + JSON.stringify(result) + '</code>'
    );
});

//  search() : индекс первого совпадения 
document.getElementById('btnSearch').addEventListener('click', () => {
    const re = buildRegex();
    if (!re) return;

    const index = regexInput.value.search(re);
    showRegexResult(
        '<strong>search()</strong> — индекс первого совпадения: <code>' +
        index + '</code>' + (index === -1 ? ' (не найдено)' : '')
    );
});

//  replace() : замена 
document.getElementById('btnReplace').addEventListener('click', () => {
    const re = buildRegex();
    if (!re) return;

    const replaced = regexInput.value.replace(re, '[ЗАМЕНЕНО]');
    showRegexResult(
        '<strong>replace()</strong> — результат:<br><code>' +
        replaced + '</code>'
    );
});

//  split() : разбиение строки 
document.getElementById('btnSplit').addEventListener('click', () => {
    const re = buildRegex();
    if (!re) return;

    const parts = regexInput.value.split(re);
    showRegexResult(
        '<strong>split()</strong> — частей: ' + parts.length + '<br>' +
        '<code>' + JSON.stringify(parts) + '</code>'
    );
});