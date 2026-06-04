<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Анкета разработчика - Задание 4</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .form-content {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        .required:after {
            content: " *";
            color: red;
        }

        input[type="text"],
        input[type="tel"],
        input[type="email"],
        input[type="date"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }

        /* Стиль для полей с ошибками */
        .error-field {
            border: 2px solid red !important;
            background-color: #fff0f0 !important;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #667eea;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 5px;
        }

        .radio-group label {
            display: inline-flex;
            align-items: center;
            font-weight: normal;
            margin-bottom: 0;
        }

        .radio-group input {
            width: auto;
            margin-right: 5px;
        }

        select[multiple] {
            height: 150px;
        }

        .checkbox-group {
            margin: 20px 0;
        }

        .checkbox-group label {
            display: inline-flex;
            align-items: center;
            font-weight: normal;
        }

        .checkbox-group input {
            width: auto;
            margin-right: 10px;
        }

        .submit-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: transform 0.2s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
        }

        /* Сообщения об ошибках */
        .error-messages {
            background: #fee;
            border-left: 4px solid #c33;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error-item {
            color: #c33;
            margin: 5px 0;
            font-size: 14px;
        }

        .success-message {
            background: #efe;
            color: #3c3;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #3c3;
        }

        .field-hint {
            font-size: 12px;
            color: #888;
            margin-top: 5px;
        }

        hr {
            margin: 20px 0;
            border: none;
            border-top: 1px solid #e0e0e0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📝 Анкета разработчика</h1>
            <p>Задание 4 - Валидация с использованием Cookies</p>
        </div>
        <div class="form-content">
            <?php if (!empty($messages)): ?>
                <div class="error-messages">
                    <?php foreach ($messages as $message): ?>
                        <?= $message ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <!-- Поле ФИО -->
                <div class="form-group">
                    <label class="required">ФИО</label>
                    <input type="text" name="fio" 
                           class="<?= $errors['fio'] ? 'error-field' : '' ?>"
                           value="<?= htmlspecialchars($values['fio'] ?? '') ?>"
                           placeholder="Иванов Иван Иванович">
                    <div class="field-hint">Только буквы, пробелы и дефисы. От 2 до 150 символов.</div>
                </div>
                
                <!-- Поле Телефон -->
                <div class="form-group">
                    <label class="required">Телефон</label>
                    <input type="tel" name="phone" 
                           class="<?= $errors['phone'] ? 'error-field' : '' ?>"
                           value="<?= htmlspecialchars($values['phone'] ?? '') ?>"
                           placeholder="+7 (123) 456-78-90">
                    <div class="field-hint">Формат: +7 (123) 456-78-90</div>
                </div>
                
                <!-- Поле Email -->
                <div class="form-group">
                    <label class="required">E-mail</label>
                    <input type="email" name="email" 
                           class="<?= $errors['email'] ? 'error-field' : '' ?>"
                           value="<?= htmlspecialchars($values['email'] ?? '') ?>"
                           placeholder="ivan@example.com">
                    <div class="field-hint">Пример: user@domain.com</div>
                </div>
                
                <!-- Поле Дата рождения -->
                <div class="form-group">
                    <label class="required">Дата рождения</label>
                    <input type="date" name="birth_date" 
                           class="<?= $errors['birth_date'] ? 'error-field' : '' ?>"
                           value="<?= htmlspecialchars($values['birth_date'] ?? '') ?>">
                    <div class="field-hint">Возраст должен быть от 18 до 120 лет</div>
                </div>
                
                <!-- Пол -->
                <div class="form-group">
                    <label class="required">Пол</label>
                    <div class="radio-group">
                        <label>
                            <input type="radio" name="gender" value="male" 
                                   <?= (($values['gender'] ?? '') == 'male') ? 'checked' : '' ?>>
                            Мужской
                        </label>
                        <label>
                            <input type="radio" name="gender" value="female" 
                                   <?= (($values['gender'] ?? '') == 'female') ? 'checked' : '' ?>>
                            Женский
                        </label>
                    </div>
                </div>
                
                <!-- Любимые языки программирования -->
                <div class="form-group">
                    <label class="required">Любимые языки программирования</label>
                    <select name="languages[]" multiple 
                            class="<?= $errors['languages'] ? 'error-field' : '' ?>"
                            size="6">
                        <?php
                        $allLanguages = ['Pascal', 'C', 'C++', 'JavaScript', 'PHP', 'Python', 'Java', 'Haskell', 'Clojure', 'Prolog', 'Scala', 'Go'];
                        $selectedLangs = $values['languages'] ?? [];
                        if (!is_array($selectedLangs)) {
                            $selectedLangs = [];
                        }
                        foreach ($allLanguages as $lang):
                            $selected = in_array($lang, $selectedLangs) ? 'selected' : '';
                        ?>
                            <option value="<?= $lang ?>" <?= $selected ?>><?= $lang ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="field-hint">Удерживайте Ctrl для множественного выбора. Выберите хотя бы один язык.</div>
                </div>
                
                <!-- Биография -->
                <div class="form-group">
                    <label>Биография</label>
                    <textarea name="biography" 
                              class="<?= $errors['biography'] ? 'error-field' : '' ?>"
                              placeholder="Расскажите о себе..."><?= htmlspecialchars($values['biography'] ?? '') ?></textarea>
                    <div class="field-hint">Необязательно. Максимум 5000 символов.</div>
                </div>
                
                <!-- Чекбокс контракта -->
                <div class="checkbox-group">
                    <label>
                        <input type="checkbox" name="contract" value="1" 
                               <?= (($values['contract'] ?? '') == '1') ? 'checked' : '' ?>
                               class="<?= $errors['contract'] ? 'error-field' : '' ?>">
                        Я ознакомлен(а) с контрактом и согласен(на) с условиями
                    </label>
                </div>
                
                <input type="submit" class="submit-btn" value="💾 Сохранить">
            </form>
        </div>
    </div>
</body>
</html>