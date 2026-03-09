<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>মেসেজ টেমপ্লেট | সোনার প্রাসাদ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?php include 'sidebar.php'; ?>
            
            <div class="col-md-10 p-4">
                <h3 class="fw-bold mb-4 text-dark">মেসেজ টেমপ্লেট ও এক্টিভেশন</h3>
                
                <div class="bg-white shadow-sm p-4 rounded border mb-4">
                    <h5 class="fw-bold text-success mb-3">নতুন টেমপ্লেট তৈরি করুন</h5>
                    <form action="<?= ROOT_URL ?>admin/message/template/save" method="POST" class="row g-3">
                        <div class="col-md-4">
                            <label class="fw-bold">টাইটেল (Subject)</label>
                            <input type="text" name="title" class="form-control" required placeholder="যেমন: ৩ মাসের বকেয়া">
                        </div>
                        <div class="col-md-8">
                            <label class="fw-bold">মেসেজ (SMS Text)</label>
                            <textarea name="message" class="form-control" rows="2" required placeholder="আপনার মেসেজ লিখুন..."></textarea>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-dark fw-bold px-5">সেভ করুন</button>
                        </div>
                    </form>
                </div>

                <div class="bg-white shadow-sm p-4 rounded border">
                    <h5 class="fw-bold text-primary mb-3">সংরক্ষিত টেমপ্লেটসমূহ</h5>
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr><th>টাইটেল</th><th>মেসেজ</th><th>বর্তমান অবস্থা</th><th>অ্যাকশন</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($templates as $tpl): ?>
                            <tr>
                                <td class="fw-bold"><?= htmlspecialchars($tpl['title']) ?></td>
                                <td><?= htmlspecialchars($tpl['message']) ?></td>
                                <td class="text-center">
                                    <?php if($tpl['status'] == 1): ?>
                                        <span class="badge bg-success fs-6">এক্টিভ <i class="bi bi-check-circle"></i></span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">বন্ধ আছে</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if($tpl['status'] == 0): ?>
                                        <form action="<?= ROOT_URL ?>admin/message/template/activate" method="POST">
                                            <input type="hidden" name="id" value="<?= $tpl['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-primary fw-bold">এক্টিভ করুন</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</body>
</html>