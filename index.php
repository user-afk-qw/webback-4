<?php
/**
 * Задание 4: Валидация формы с использованием Cookies
 * - Проверка всех полей регулярными выражениями
 * - Сохранение ошибок в Cookies
 * - Подсветка полей с ошибками
 * - Сохранение валидных данных в Cookies на год
 */

header('Content-Type: text/html; charset=UTF-8');

// Подключение к БД (как в задании 3)
$db_user = 'u82292';
$db_pass = '7009026';
$db_name = 'u82292';

try {
    $db = new PDO("mysql:host=localhost;dbname=$db_name;charset=utf8", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch(PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}

// Функция для валидации с регулярками
function validateField($field, $value, $pattern, $errorMessage) {
    if (empty($value)) {
        return ['error' => true, 'message' => 'Поле обязательно для заполнения'];
    }
    if (!preg_match($pattern, $value)) {
        return ['error' => true, 'message' => $errorMessage];
    }
    return ['error' => false, 'message' => ''];
}

// Список допустимых языков
$validLanguages = ['Pascal', 'C', 'C++', 'JavaScript', 'PHP', 'Python', 'Java', 'Haskell', 'Clojure', 'Prolog', 'Scala', 'Go'];

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $messages = [];
    $errors = [];
    $values = [];

    // Проверяем куки с сообщением об успешном сохранении
    if (!empty($_COOKIE['save'])) {
        setcookie('save', '', time() - 3600);
        $messages[] = '<div class="success-message">✅ Спасибо, данные успешно сохранены!</div>';
    }

    // Определяем поля для проверки
    $fields = [
        'fio' => ['regex' => '/^[а-яА-ЯёЁa-zA-Z\s\-]{2,150}$/u', 'errorMsg' => 'Только буквы, пробелы и дефисы (2-150 символов)'],
        'phone' => ['regex' => '/^[\+\d\s\(\)\-]{10,20}$/', 'errorMsg' => 'Формат: +7 (123) 456-78-90'],
        'email' => ['regex' => '/^[^\s@]+@([^\s@.,]+\.)+[^\s@.,]{2,}$/', 'errorMsg' => 'Неверный формат email'],
        'birth_date' => ['regex' => '/^\d{4}-\d{2}-\d{2}$/', 'errorMsg' => 'Формат: ГГГГ-ММ-ДД'],
        'gender' => ['regex' => '/^(male|female)$/', 'errorMsg' => 'Выберите пол'],
        'biography' => ['regex' => '/^.{0,5000}$/s', 'errorMsg' => 'Максимум 5000 символов'],
        'contract' => ['regex' => '/^1$/', 'errorMsg' => 'Необходимо согласие с контрактом'],
        'languages' => ['regex' => '/.+/', 'errorMsg' => 'Выберите хотя бы один язык']
    ];

    // Проверяем наличие ошибок в куках
    foreach ($fields as $field => $rules) {
        $errors[$field] = !empty($_COOKIE[$field . '_error']);
        if ($errors[$field]) {
            $errorMsg = $_COOKIE[$field . '_error_msg'] ?? $rules['errorMsg'];
            $messages[] = '<div class="error-item">❌ Ошибка в поле "' . getFieldName($field) . '": ' . htmlspecialchars($errorMsg) . '</div>';
            setcookie($field . '_error', '', time() - 3600);
            setcookie($field . '_error_msg', '', time() - 3600);
        }
        
        // Загружаем сохраненные значения из кук
        $values[$field] = $_COOKIE[$field . '_value'] ?? '';
        
        // Для множественного выбора языков
        if ($field == 'languages' && !empty($_COOKIE['languages_value'])) {
            $values[$field] = explode(',', $_COOKIE['languages_value']);
        }
    }

    // Включаем форму
    include('form.php');
    exit();
}

// ----- Обработка POST запроса -----
else {
    $hasErrors = false;
    
    // 1. Валидация ФИО
    $fio = trim($_POST['fio'] ?? '');
    $pattern = '/^[а-яА-ЯёЁa-zA-Z\s\-]{2,150}$/u';
    if (empty($fio)) {
        setcookie('fio_error', '1', time() + 86400);
        setcookie('fio_error_msg', 'ФИО обязательно для заполнения', time() + 86400);
        $hasErrors = true;
    } elseif (!preg_match($pattern, $fio)) {
        setcookie('fio_error', '1', time() + 86400);
        setcookie('fio_error_msg', 'Только буквы, пробелы и дефисы (2-150 символов)', time() + 86400);
        $hasErrors = true;
    }
    // Сохраняем значение на год (если нет ошибки - перезапишем позже)
    setcookie('fio_value', $fio, time() + 365 * 86400);
    
    // 2. Валидация телефона
    $phone = trim($_POST['phone'] ?? '');
    $pattern = '/^[\+\d\s\(\)\-]{10,20}$/';
    if (empty($phone)) {
        setcookie('phone_error', '1', time() + 86400);
        setcookie('phone_error_msg', 'Телефон обязателен', time() + 86400);
        $hasErrors = true;
    } elseif (!preg_match($pattern, $phone)) {
        setcookie('phone_error', '1', time() + 86400);
        setcookie('phone_error_msg', 'Неверный формат. Пример: +7 (123) 456-78-90', time() + 86400);
        $hasErrors = true;
    }
    setcookie('phone_value', $phone, time() + 365 * 86400);
    
    // 3. Валидация email
    $email = trim($_POST['email'] ?? '');
    $pattern = '/^[^\s@]+@([^\s@.,]+\.)+[^\s@.,]{2,}$/';
    if (empty($email)) {
        setcookie('email_error', '1', time() + 86400);
        setcookie('email_error_msg', 'Email обязателен', time() + 86400);
        $hasErrors = true;
    } elseif (!preg_match($pattern, $email)) {
        setcookie('email_error', '1', time() + 86400);
        setcookie('email_error_msg', 'Неверный формат email. Пример: user@example.com', time() + 86400);
        $hasErrors = true;
    }
    setcookie('email_value', $email, time() + 365 * 86400);
    
    // 4. Валидация даты рождения
    $birth_date = $_POST['birth_date'] ?? '';
    $pattern = '/^\d{4}-\d{2}-\d{2}$/';
    if (empty($birth_date)) {
        setcookie('birth_date_error', '1', time() + 86400);
        setcookie('birth_date_error_msg', 'Дата рождения обязательна', time() + 86400);
        $hasErrors = true;
    } elseif (!preg_match($pattern, $birth_date)) {
        setcookie('birth_date_error', '1', time() + 86400);
        setcookie('birth_date_error_msg', 'Неверный формат даты (ГГГГ-ММ-ДД)', time() + 86400);
        $hasErrors = true;
    } else {
        $date = DateTime::createFromFormat('Y-m-d', $birth_date);
        $age = date_diff($date, new DateTime())->y;
        if ($age < 18 || $age > 120) {
            setcookie('birth_date_error', '1', time() + 86400);
            setcookie('birth_date_error_msg', 'Возраст должен быть от 18 до 120 лет', time() + 86400);
            $hasErrors = true;
        }
    }
    setcookie('birth_date_value', $birth_date, time() + 365 * 86400);
    
    // 5. Валидация пола
    $gender = $_POST['gender'] ?? '';
    $pattern = '/^(male|female)$/';
    if (empty($gender)) {
        setcookie('gender_error', '1', time() + 86400);
        setcookie('gender_error_msg', 'Выберите пол', time() + 86400);
        $hasErrors = true;
    } elseif (!preg_match($pattern, $gender)) {
        setcookie('gender_error', '1', time() + 86400);
        setcookie('gender_error_msg', 'Недопустимое значение пола', time() + 86400);
        $hasErrors = true;
    }
    setcookie('gender_value', $gender, time() + 365 * 86400);
    
    // 6. Валидация языков (множественный выбор)
    $languages = $_POST['languages'] ?? [];
    if (empty($languages)) {
        setcookie('languages_error', '1', time() + 86400);
        setcookie('languages_error_msg', 'Выберите хотя бы один язык программирования', time() + 86400);
        $hasErrors = true;
    } else {
        foreach ($languages as $lang) {
            if (!in_array($lang, $validLanguages)) {
                setcookie('languages_error', '1', time() + 86400);
                setcookie('languages_error_msg', 'Выбран недопустимый язык', time() + 86400);
                $hasErrors = true;
                break;
            }
        }
    }
    // Сохраняем выбранные языки (через запятую)
    setcookie('languages_value', implode(',', $languages), time() + 365 * 86400);
    
    // 7. Валидация биографии (опционально, но с ограничением длины)
    $biography = trim($_POST['biography'] ?? '');
    if (strlen($biography) > 5000) {
        setcookie('biography_error', '1', time() + 86400);
        setcookie('biography_error_msg', 'Биография не должна превышать 5000 символов', time() + 86400);
        $hasErrors = true;
    }
    setcookie('biography_value', $biography, time() + 365 * 86400);
    
    // 8. Валидация чекбокса контракта
    $contract = isset($_POST['contract']) && $_POST['contract'] == '1' ? '1' : '';
    $pattern = '/^1$/';
    if (empty($contract)) {
        setcookie('contract_error', '1', time() + 86400);
        setcookie('contract_error_msg', 'Необходимо подтвердить ознакомление с контрактом', time() + 86400);
        $hasErrors = true;
    }
    setcookie('contract_value', $contract, time() + 365 * 86400);
    
    // Если есть ошибки - перезагружаем страницу
    if ($hasErrors) {
        header('Location: index.php');
        exit();
    }
    
    // --- Нет ошибок - сохраняем в БД ---
    
    // Удаляем все куки с ошибками
    $errorCookies = ['fio_error', 'phone_error', 'email_error', 'birth_date_error', 'gender_error', 'languages_error', 'biography_error', 'contract_error'];
    foreach ($errorCookies as $cookie) {
        setcookie($cookie, '', time() - 3600);
        setcookie($cookie . '_msg', '', time() - 3600);
    }
    
    try {
        $db->beginTransaction();
        
        // Вставка в applications
        $stmt = $db->prepare("INSERT INTO applications (full_name, phone, email, birth_date, gender, biography, contract_agreed) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$fio, $phone, $email, $birth_date, $gender, $biography, (int)$contract]);
        $app_id = $db->lastInsertId();
        
        // Вставка языков
        $lang_stmt = $db->prepare("SELECT id FROM programming_languages WHERE name = ?");
        $insert_lang = $db->prepare("INSERT INTO application_languages (application_id, language_id) VALUES (?, ?)");
        
        foreach ($languages as $lang_name) {
            $lang_stmt->execute([$lang_name]);
            $lang = $lang_stmt->fetch();
            if ($lang) {
                $insert_lang->execute([$app_id, $lang['id']]);
            }
        }
        
        $db->commit();
        
        // Сохраняем куку об успехе
        setcookie('save', '1', time() + 30);
        
        // Перенаправляем на GET
        header('Location: index.php');
        exit();
        
    } catch(PDOException $e) {
        $db->rollBack();
        setcookie('save_error', '1', time() + 86400);
        header('Location: index.php');
        exit();
    }
}

// Вспомогательная функция для получения названий полей
function getFieldName($field) {
    $names = [
        'fio' => 'ФИО',
        'phone' => 'Телефон',
        'email' => 'E-mail',
        'birth_date' => 'Дата рождения',
        'gender' => 'Пол',
        'languages' => 'Языки программирования',
        'biography' => 'Биография',
        'contract' => 'Согласие с контрактом'
    ];
    return $names[$field] ?? $field;
}
?>