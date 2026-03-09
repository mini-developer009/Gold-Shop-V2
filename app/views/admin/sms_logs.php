<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>মেসেজ চেক | সোনার প্রাসাদ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> body { font-family: sans-serif; background-color: #f4f6f9; } </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?php include 'sidebar.php'; ?>
            
            <div class="col-md-10 p-4">
                <h3 class="fw-bold mb-4 text-dark">সর্বশেষ মেসেজ লগ (Sent SMS)</h3>
                <div class="bg-white shadow-sm p-4 rounded border">
                    <table class="table table-bordered table-striped text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>মোবাইল নম্বর</th>
                                <th>মেসেজ টেক্সট</th>
                                <th>স্ট্যাটাস</th>
                                <th>স্ট্যাটাস কোড</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($logs as $log): ?>
                            <tr>
                                <td class="fw-bold"><?= htmlspecialchars($log['mobile_no']) ?></td>
                                <td class="text-start" style="max-width: 400px;"><?= htmlspecialchars($log['massege']) ?></td>
                                <td>
                                    <?php if($log['sms_status'] == 1): ?>
                                        <span class="badge bg-success">সফল</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">ফেইলড</span>
                                    <?php endif; ?>
                                </td>
                                <td><small class="text-muted">Remaining: <?= $log['remaing_sms'] ?></small></td>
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