<?php
$message = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // данные из формы
    $name = htmlspecialchars($_POST['patient_name']);
    $doctor = htmlspecialchars($_POST['doctor']);
    $time = htmlspecialchars($_POST['appointment_time']);
    $logDate = date("d.m.Y H:i");

    // CSV
    $file = fopen('appointments.csv', 'a');
    fputcsv($file, [$name, $doctor, $time, $logDate], ';');
    fclose($file);

    $message = "Пациент $name успешно записан";
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Клиника</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Медицинский центр</h1>

    <?php if ($message): ?>
        <div class="success-msg"><?php echo $message; ?></div>
    <?php endif; ?>

    <h2>Онлайн запись</h2>
    <form action="index.php" method="POST">
        <label for="patient_name">ФИО Пациента:</label>
        <input type="text" id="patient_name" name="patient_name" placeholder="Введите ваше имя" required>

        <label for="doctor">Выберите специалиста:</label>
        <select id="doctor" name="doctor">
            <option value="Терапевт">Терапевт</option>
            <option value="Окулист">Окулист</option>
            <option value="Невролог">Невролог</option>
        </select>

        <label for="appointment_time">Желаемая дата и время:</label>
        <input type="datetime-local" id="appointment_time" name="appointment_time" required>

        <button type="submit">Подтвердить запись</button>
    </form>

    <hr>
    <h2>Поиск записи</h2>
    <form action="index.php" method="GET" style="background: #e3f2fd; border-color: #bbdefb;">
        <label for="search">Введите фамилию для поиска:</label>
        <input type="text" id="search" name="search" placeholder="Например: Иванов">
        <button type="submit" style="background-color: #1976d2;">Найти</button>
        <a href="index.php" style="margin-left: 10px; font-size: 14px;">Сбросить фильтр</a>
    </form>

    <hr>
    <h2>Журнал приемов</h2>
    <table>
        <thead>
            <tr>
                <th>Пациент</th>
                <th>Врач</th>
                <th>Время приема</th>
                <th>Дата записи</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $searchQuery = isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '';

            if (file_exists('appointments.csv')) {
                $f = fopen('appointments.csv', 'r');
                while (($row = fgetcsv($f, 1000, ';')) !== FALSE) {
                    
                   
                    if ($searchQuery == '' || mb_stripos($row[0], $searchQuery) !== false) {
                        echo "<tr>";
                        foreach ($row as $cell) {
                            echo "<td>" . htmlspecialchars($cell) . "</td>";
                        }
                        echo "</tr>";
                    }
                }
                fclose($f);
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>