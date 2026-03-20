<?php
$student_surname = "Чуфаров";
$student_name = "Сергей";
$student_patronymic = "Борисович";
$student_group = "241-351";
$lab_number = "6";
$lab_title = "Формы. Обработка данных. Отправка email.";

$page_title = "$student_surname $student_name $student_patronymic, $student_group, ЛР №$lab_number: $lab_title";
//cd C:\xampp\htdocs\lab6

//php -S localhost:8000


$fio_default = '';
$group_default = '';
$a_default = mt_rand(1, 20);
$b_default = mt_rand(1, 20);
$c_default = mt_rand(1, 20);
$answer_default = '';
$about_default = '';
$email_default = '';
$task_default = 'triangle_area';
$version_default = 'browser';
$send_mail_checked = false;

$processed = false;
$user_result = null;
$computed_result = null;
$task_name = '';
$test_passed = false;
$output_text = '';
$show_form = true;
$email_sent = false;



$is_repeat = false;
if (!isset($_POST['A']) && isset($_GET['fio']) && isset($_GET['group']) && $_GET['fio'] !== '' && $_GET['group'] !== '') {
    $is_repeat = true;
    

    $fio_default = urldecode($_GET['fio']);
    $group_default = urldecode($_GET['group']);
    

    $task_default = isset($_GET['task']) ? $_GET['task'] : 'triangle_area';
    $version_default = isset($_GET['version']) ? $_GET['version'] : 'browser';
    $send_mail_checked = isset($_GET['send_mail']) && $_GET['send_mail'] == '1';
    

    $a_default = mt_rand(1, 20);
    $b_default = mt_rand(1, 20);
    $c_default = mt_rand(1, 20);
    
  
    $answer_default = '';
    $email_default = '';
}


if (isset($_POST['A'])) {
    $processed = true;
    $show_form = false;
    
 
    $fio = trim($_POST['fio']);
    $group = trim($_POST['group']);
    $a = str_replace(',', '.', $_POST['A']);
    $b = str_replace(',', '.', $_POST['B']);
    $c = str_replace(',', '.', $_POST['C']);
    $user_answer = str_replace(',', '.', trim($_POST['answer']));
    $about = trim($_POST['about']);
    $email = trim($_POST['email']);
    $task = $_POST['task'];
    $version = $_POST['version'];
    $send_mail = isset($_POST['send_mail']);
    

    $a = is_numeric($a) ? (float)$a : 0;
    $b = is_numeric($b) ? (float)$b : 0;
    $c = is_numeric($c) ? (float)$c : 0;
    

    switch ($task) {
        case 'triangle_area':
            $p = ($a + $b + $c) / 2;
            $computed_result = sqrt($p * ($p - $a) * ($p - $b) * ($p - $c));
            $task_name = 'Площадь треугольника (формула Герона)';
            break;
        case 'triangle_perimeter':
            $computed_result = $a + $b + $c;
            $task_name = 'Периметр треугольника';
            break;
        case 'parallelepiped_volume':
            $computed_result = $a * $b * $c;
            $task_name = 'Объем прямоугольного параллелепипеда';
            break;
        case 'arithmetic_mean':
            $computed_result = ($a + $b + $c) / 3;
            $task_name = 'Среднее арифметическое';
            break;
        case 'hypotenuse':
            $computed_result = sqrt($a * $a + $b * $b);
            $task_name = 'Гипотенуза (A и B - катеты)';
            break;
        case 'quadratic_root':
            $discriminant = $b * $b - 4 * $a * $c;
            if ($discriminant >= 0) {
                $computed_result = (-$b + sqrt($discriminant)) / (2 * $a);
            } else {
                $computed_result = 'Нет действительных корней';
            }
            $task_name = 'Первый корень квадратного уравнения';
            break;
    }
    
   
    if (is_numeric($computed_result)) {
        $computed_result = round($computed_result, 2);
    }
    

    $user_result = $user_answer;
    if (is_numeric($user_answer) && is_numeric($computed_result)) {
        $test_passed = (abs($user_answer - $computed_result) < 0.01);
    } else {
        $test_passed = false;
    }
    

    $output_text = '';
    $output_text .= "ФИО: $fio\n";
    $output_text .= "Группа: $group\n";
    if (!empty($about)) {
        $output_text .= "\nО себе: $about\n";
    }
    $output_text .= "\nРешаемая задача: $task_name\n";
    $output_text .= "Входные данные: A=$a, B=$b, C=$c\n";
    $output_text .= "Предполагаемый результат: " . ($user_answer !== '' ? $user_answer : 'не введен') . "\n";
    $output_text .= "Вычисленный результат: " . (is_numeric($computed_result) ? $computed_result : $computed_result) . "\n";
    $output_text .= "\n" . ($test_passed ? "ТЕСТ ПРОЙДЕН" : "ОШИБКА: ТЕСТ НЕ ПРОЙДЕН") . "\n";
    

    if ($send_mail && !empty($email)) {
        $subject = "Результаты тестирования";
        $headers = "From: lab6@localhost\n";
        $headers .= "Content-Type: text/plain; charset=utf-8\n";
        
        $email_text = str_replace("\n", "\r\n", $output_text);
        
        if (mail($email, $subject, $email_text, $headers)) {
            $email_sent = true;
        }
    }
    
  
    $fio_default = $fio;
    $group_default = $group;
    $a_default = $a;
    $b_default = $b;
    $c_default = $c;
    $about_default = $about;
    $email_default = $email;
    $task_default = $task;
    $version_default = $version;
    $send_mail_checked = $send_mail;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script>
        function toggleEmailField() {
            var checkbox = document.getElementById('send_mail');
            var emailRow = document.getElementById('email_row');
            emailRow.style.display = checkbox.checked ? 'flex' : 'none';
        }
        
        window.onload = function() {
            <?php if ($send_mail_checked): ?>
            document.getElementById('send_mail').checked = true;
            document.getElementById('email_row').style.display = 'flex';
            <?php endif; ?>
        };
    </script>
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo-container">
                <div class="logo-text">
                    <?php echo "$student_surname $student_name $student_patronymic"; ?><br>
                    <small><?php echo "$student_group, ЛР №$lab_number"; ?></small>
                </div>
            </div>
        </div>
    </header>

    <main>
        <section id="test-form">
            <h2>Тестирование математических задач</h2>
            
            <?php if ($processed): ?>
                <div class="results <?php echo $version_default == 'print' ? 'print-version' : ''; ?>">
                    <h3>Результаты тестирования</h3>
                    <div class="result-content">
                        <?php echo nl2br(htmlspecialchars($output_text)); ?>
                    </div>
                    
                    <?php if ($send_mail_checked): ?>
                        <p class="email-info">
                            <?php if ($email_sent): ?>
                                Результаты теста были автоматически отправлены на e-mail <strong><?php echo htmlspecialchars($email); ?></strong>
                            <?php else: ?>
                                Не удалось отправить результаты на e-mail <strong><?php echo htmlspecialchars($email); ?></strong> (проверьте настройки почты)
                            <?php endif; ?>
                        </p>
                    <?php endif; ?>
                    
                    <?php if ($version_default == 'browser'): ?>
                        <a href="?fio=<?php echo urlencode($fio_default); ?>&group=<?php echo urlencode($group_default); ?>&task=<?php echo urlencode($task_default); ?>&version=<?php echo urlencode($version_default); ?>&send_mail=<?php echo $send_mail_checked ? '1' : '0'; ?>" class="repeat-button">
                            Повторить тест
                        </a>
                    <?php endif; ?>
                </div>
                
            <?php else: ?>
                <form method="post" action="" class="test-form">
                    <div class="form-row">
                        <label for="fio">ФИО:</label>
                        <input type="text" id="fio" name="fio" value="<?php echo htmlspecialchars($fio_default); ?>" required>
                    </div>
                    
                    <div class="form-row">
                        <label for="group">Номер группы:</label>
                        <input type="text" id="group" name="group" value="<?php echo htmlspecialchars($group_default); ?>" required>
                    </div>
                    
                    <div class="form-row">
                        <label for="A">Значение А:</label>
                        <input type="text" id="A" name="A" value="<?php echo $a_default; ?>" required>
                    </div>
                    
                    <div class="form-row">
                        <label for="B">Значение В:</label>
                        <input type="text" id="B" name="B" value="<?php echo $b_default; ?>" required>
                    </div>
                    
                    <div class="form-row">
                        <label for="C">Значение С:</label>
                        <input type="text" id="C" name="C" value="<?php echo $c_default; ?>" required>
                    </div>
                    
                    <div class="form-row">
                        <label for="answer">Ваш ответ:</label>
                        <input type="text" id="answer" name="answer" value="<?php echo htmlspecialchars($answer_default); ?>">
                    </div>
                    
                    <div class="form-row">
                        <label for="about">Немного о себе:</label>
                        <textarea id="about" name="about" rows="3"><?php echo htmlspecialchars($about_default); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <label for="task">Выберите задачу:</label>
                        <select id="task" name="task">
                            <option value="triangle_area" <?php echo $task_default == 'triangle_area' ? 'selected' : ''; ?>>Площадь треугольника</option>
                            <option value="triangle_perimeter" <?php echo $task_default == 'triangle_perimeter' ? 'selected' : ''; ?>>Периметр треугольника</option>
                            <option value="parallelepiped_volume" <?php echo $task_default == 'parallelepiped_volume' ? 'selected' : ''; ?>>Объем параллелепипеда</option>
                            <option value="arithmetic_mean" <?php echo $task_default == 'arithmetic_mean' ? 'selected' : ''; ?>>Среднее арифметическое</option>
                            <option value="hypotenuse" <?php echo $task_default == 'hypotenuse' ? 'selected' : ''; ?>>Гипотенуза</option>
                            <option value="quadratic_root" <?php echo $task_default == 'quadratic_root' ? 'selected' : ''; ?>>Корень уравнения</option>
                        </select>
                    </div>
                    
                    <div class="form-row checkbox-row">
                        <input type="checkbox" id="send_mail" name="send_mail" onclick="toggleEmailField()" <?php echo $send_mail_checked ? 'checked' : ''; ?>>
                        <label for="send_mail">отправить результат теста по e-mail</label>
                    </div>
                    
                    <div class="form-row" id="email_row" style="display: <?php echo $send_mail_checked ? 'flex' : 'none'; ?>;">
                        <label for="email">Ваш e-mail:</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email_default); ?>">
                    </div>
                    
                    <div class="form-row">
                        <label for="version">Версия:</label>
                        <select id="version" name="version">
                            <option value="browser" <?php echo $version_default == 'browser' ? 'selected' : ''; ?>>для просмотра в браузере</option>
                            <option value="print" <?php echo $version_default == 'print' ? 'selected' : ''; ?>>для печати</option>
                        </select>
                    </div>
                    
                    <div class="form-row button-row">
                        <button type="submit" class="submit-button">Проверить</button>
                    </div>
                </form>
            <?php endif; ?>
        </section>
    </main>

    <footer id="footer">
        <div class="footer-container">
            <div class="footer-info">
                <p><?php echo "$student_surname $student_name $student_patronymic, $student_group"; ?></p>
                <p>ЛР №<?php echo $lab_number; ?></p>
            </div>
            <div class="footer-date">
                <p>Сформировано <?php 
                    date_default_timezone_set('Europe/Moscow');
                    echo date('d.m.Y в H:i:s'); 
                ?></p>
            </div>
        </div>
    </footer>
</body>
</html>