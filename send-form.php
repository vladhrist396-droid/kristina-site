<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $service = $_POST['service'];
    $master = $_POST['master'];
    $date = $_POST['date'];
    
    $to = "ваш-email@yandex.ru"; // ЗАМЕНИТЕ НА СВОЙ EMAIL!
    $subject = "Новая запись в салон Кристина";
    $message = "Имя: $name\nТелефон: $phone\nУслуга: $service\nМастер: $master\nДата: $date";
    $headers = "From: сайт@кристина.рф";
    
    if (mail($to, $subject, $message, $headers)) {
        echo "Спасибо! Мы свяжемся с вами для подтверждения записи.";
    } else {
        echo "Ошибка при отправке. Попробуйте позже.";
    }
}
?>
