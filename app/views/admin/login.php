<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>লগইন | সোনার প্রাসাদ এডমিন</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Noto Sans Bengali', sans-serif; background-color: #0a0a0a; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .login-card { background: #1a1a1a; border: 2px solid #D4AF37; border-radius: 10px; padding: 40px; width: 100%; max-width: 400px; box-shadow: 0 0 20px rgba(212, 175, 55, 0.2); }
        .text-gold { color: #D4AF37; }
        .bg-gold { background-color: #C9A227 !important; color: #000; font-weight: bold; }
        .form-control { background: #2a2a2a; color: #fff; border: 1px solid #444; }
        .form-control:focus { background: #333; color: #fff; border-color: #D4AF37; box-shadow: none; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <h2 class="text-gold fw-bold">সোনার প্রাসাদ</h2>
            <p class="text-white-50">এডমিন প্যানেল লগইন</p>
        </div>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger text-center p-2 mb-3">
                ভুল ইউজারনেম বা পাসওয়ার্ড!
            </div>
        <?php endif; ?>
        <form action="/gold/admin/authenticate" method="POST">
            <div class="mb-3">
                <label class="form-label text-white">ইউজারনেম</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-4">
                <label class="form-label text-white">পাসওয়ার্ড</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn bg-gold w-100">প্রবেশ করুন</button>
        </form>
        <div class="text-center mt-3">
            <a href="/gold" class="text-gold text-decoration-none">← ওয়েবসাইটে ফিরে যান</a>
        </div>
    </div>
</body>
</html>