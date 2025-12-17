<?php
include 'config.php';
session_start();

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    header('Location: login.php');
    exit();
}

if(isset($_POST['send'])){

   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $number = $_POST['number'];
   $msg = mysqli_real_escape_string($conn, $_POST['message']);

   if (!preg_match('/^(03[2-9]|05[6|8|9]|07[0-9]|08[1-9]|09[0-9])[0-9]{7}$/', $number)) {
        $message[] = 'Số điện thoại không hợp lệ! Vui lòng nhập đúng số của nhà mạng Việt Nam.';
   } else {
        $select_message = mysqli_query($conn, "SELECT * FROM `message` WHERE name = '$name' AND email = '$email' AND number = '$number' AND message = '$msg'") or die('query failed');

        if(mysqli_num_rows($select_message) > 0){
            $message[] = 'Tin nhắn đã được gửi trước đó!';
        } else {
            mysqli_query($conn, "INSERT INTO `message`(user_id, name, email, number, message) VALUES('$user_id', '$name', '$email', '$number', '$msg')") or die('query failed');
            $message[] = 'Gửi tin nhắn thành công!';
        }
   }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên hệ</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">

    <style>
        :root{
            --primary: #8e44ad;
            --primary-2: #6d28d9;
            --text: #0f172a;
            --muted: #64748b;
            --line: #e5e7eb;
            --bg: #f8fafc;
            --card: #ffffff;
            --shadow: 0 12px 30px rgba(15, 23, 42, .10);
        }

        /* nền nhẹ nhàng cho trang */
        body{
            background: radial-gradient(1200px 600px at 10% 0%, rgba(142,68,173,.10), transparent 60%),
                        radial-gradient(900px 500px at 90% 20%, rgba(109,40,217,.10), transparent 55%),
                        var(--bg);
        }

        .contact-wrap{
            max-width: 1100px;
            margin: 40px auto 30px;
            padding: 0 16px;
        }

        .contact-head{
            margin-bottom: 18px;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .contact-title{
            margin: 0;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: .2px;
            color: var(--text);
        }

        .contact-sub{
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.6;
            max-width: 720px;
        }

        .contact-grid{
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            align-items: stretch;
        }

        .card{
            background: var(--card);
            border: 1px solid rgba(229,231,235,.9);
            border-radius: 16px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        /* Card trái (info) */
        .contact-info-card{
            position: relative;
            padding: 22px 22px 18px;
        }

        .info-badge{
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            background: linear-gradient(135deg, rgba(142,68,173,.12), rgba(109,40,217,.10));
            color: var(--primary);
            font-weight: 700;
            font-size: 13px;
            border: 1px solid rgba(142,68,173,.15);
        }

        .info-title{
            margin: 14px 0 8px;
            font-size: 22px;
            font-weight: 800;
            color: var(--text);
        }

        .info-desc{
            margin: 0 0 16px;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.7;
        }

        .info-list{
            margin: 0;
            padding: 0;
            list-style: none;
            display: grid;
            gap: 10px;
        }

        .info-item{
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 12px;
            border-radius: 12px;
            border: 1px solid rgba(229,231,235,.9);
            background: rgba(248,250,252,.7);
        }

        .info-icon{
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            color: #fff;
            background: linear-gradient(135deg, var(--primary), var(--primary-2));
            box-shadow: 0 10px 18px rgba(142,68,173,.18);
            flex: 0 0 40px;
        }

        .info-text{
            display: flex;
            flex-direction: column;
            gap: 2px;
            min-width: 0;
        }

        .info-text span{
            font-size: 12px;
            color: var(--muted);
        }
        .info-text b{
            font-size: 14px;
            color: var(--text);
            font-weight: 700;
            word-break: break-word;
        }

        .social{
            margin-top: 14px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .social a{
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(229,231,235,.9);
            color: var(--text);
            background: #fff;
            transition: transform .15s ease, box-shadow .15s ease, color .15s ease;
        }
        .social a:hover{
            transform: translateY(-2px);
            box-shadow: 0 14px 25px rgba(15,23,42,.12);
            color: var(--primary);
        }

        /* Card phải (form) */
        .contact-form-card{
            padding: 22px;
        }

        .form-title{
            margin: 0 0 6px;
            font-size: 20px;
            font-weight: 900;
            color: var(--text);
        }
        .form-note{
            margin: 0 0 16px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .grid-2{
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .field{
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 12px;
        }

        .label{
            font-size: 12px;
            color: var(--muted);
            font-weight: 700;
        }

        .input, .textarea{
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid rgba(229,231,235,.95);
            background: #fff;
            outline: none;
            font-size: 14px;
            transition: border-color .15s ease, box-shadow .15s ease, transform .15s ease;
        }
        .textarea{ min-height: 130px; resize: vertical; }

        .input:focus, .textarea:focus{
            border-color: rgba(142,68,173,.55);
            box-shadow: 0 0 0 4px rgba(142,68,173,.12);
        }

        .btn-send{
            width: 100%;
            border: none;
            padding: 12px 16px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 800;
            font-size: 15px;
            color: #fff;
            background: linear-gradient(135deg, var(--primary), var(--primary-2));
            box-shadow: 0 14px 25px rgba(142,68,173,.20);
            transition: transform .15s ease, box-shadow .15s ease, opacity .15s ease;
        }
        .btn-send:hover{ transform: translateY(-1px); opacity: .95; }
        .btn-send:active{ transform: translateY(0px); box-shadow: 0 10px 18px rgba(142,68,173,.18); }

        .form-foot{
            margin-top: 10px;
            font-size: 12px;
            color: var(--muted);
            text-align: center;
        }

        @media (max-width: 900px){
            .contact-grid{ grid-template-columns: 1fr; }
            .grid-2{ grid-template-columns: 1fr; }
            .contact-title{ font-size: 28px; }
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<div class="contact-wrap">
    <div class="contact-head">
        <div>
            <h1 class="contact-title">Liên hệ</h1>
            <p class="contact-sub">
                Chúng tôi luôn sẵn sàng lắng nghe và hỗ trợ bạn. Hãy để lại thông tin, mình sẽ phản hồi sớm nhất.
            </p>
        </div>
    </div>

    <section class="contact-grid">

        <!-- LEFT: INFO -->
        <div class="card contact-info-card">
            <div class="info-badge">
                <i class="fa-solid fa-headset"></i>
                Hỗ trợ nhanh 24/7
            </div>

            <h2 class="info-title">Kết nối với chúng tôi</h2>
            <p class="info-desc">
                Nếu bạn có thắc mắc, góp ý hoặc cần hợp tác, cứ nhắn qua form bên phải.
                Chúng tôi sẽ phản hồi trong thời gian sớm nhất.
            </p>

            <ul class="info-list">
                <li class="info-item">
                    <div class="info-icon"><i class="fas fa-phone"></i></div>
                    <div class="info-text">
                        <span>Số điện thoại</span>
                        <b>+84 777 777 777</b>
                    </div>
                </li>

                <li class="info-item">
                    <div class="info-icon"><i class="fas fa-envelope"></i></div>
                    <div class="info-text">
                        <span>Email</span>
                        <b>dh52200712@gmail.com</b>
                    </div>
                </li>

                <li class="info-item">
                    <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="info-text">
                        <span>Địa chỉ</span>
                        <b>Tp. Hồ Chí Minh</b>
                    </div>
                </li>
            </ul>

            <div class="social" aria-label="social links">
                <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" title="TikTok"><i class="fab fa-tiktok"></i></a>
                <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" title="YouTube"><i class="fab fa-youtube"></i></a>
            </div>
        </div>

        <!-- RIGHT: FORM -->
        <div class="card contact-form-card">
            <h2 class="form-title">Gửi tin nhắn</h2>
            <p class="form-note">Điền đầy đủ thông tin để mình hỗ trợ bạn nhanh hơn nhé.</p>

            <form action="" method="post" autocomplete="off">
                <div class="grid-2">
                    <div class="field">
                        <label class="label">Họ và tên</label>
                        <input type="text" name="name" required placeholder="Ví dụ: Nguyễn Văn A" class="input">
                    </div>

                    <div class="field">
                        <label class="label">Số điện thoại</label>
                        <input type="tel" name="number" required placeholder="Ví dụ: 09xxxxxxxx"
                               class="input" pattern="[0-9]{10,11}">
                    </div>
                </div>

                <div class="field">
                    <label class="label">Email</label>
                    <input type="email" name="email" required placeholder="Ví dụ: you@email.com" class="input">
                </div>

                <div class="field">
                    <label class="label">Lời nhắn</label>
                    <textarea name="message" class="textarea" placeholder="Bạn cần hỗ trợ gì?"></textarea>
                </div>

                <button type="submit" name="send" class="btn-send">
                    <i class="fa-regular fa-paper-plane" style="margin-right:8px;"></i>
                    Gửi tin nhắn
                </button>

                <div class="form-foot">
                    Bằng việc gửi, bạn đồng ý để chúng tôi liên hệ lại qua số điện thoại/email đã cung cấp.
                </div>
            </form>
        </div>

    </section>
</div>

<?php include 'footer.php'; ?>
<script src="js/script.js"></script>

</body>
</html>
