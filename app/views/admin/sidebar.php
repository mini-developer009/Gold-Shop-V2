<div class="col-md-2 bg-dark min-vh-100 p-3 text-white no-print">
    <h4 class="text-warning mb-4 mt-2 text-center border-bottom border-warning pb-2">সোনার প্রাসাদ</h4>
    <div class="mb-3 text-center"><small>স্বাগতম, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?></small></div>
    <ul class="nav flex-column">
        <li class="nav-item mb-2"><a href="<?= ROOT_URL ?>admin" class="nav-link text-warning fw-bold">ড্যাশবোর্ড</a></li>
        <li class="nav-item mb-2"><a href="#" class="nav-link text-white" data-bs-toggle="modal" data-bs-target="#rateModal">স্বর্ণের দাম ও ইতিহাস</a></li>
        <li class="nav-item mb-2"><a href="#" class="nav-link text-white" data-bs-toggle="modal" data-bs-target="#ledgerModal">নতুন লেজার এন্ট্রি</a></li>
        <li class="nav-item mt-4"><span class="text-muted ms-3 small fw-bold">এসএমএস সিস্টেম</span></li>
        <li class="nav-item mb-2"><a href="#" class="nav-link text-info fw-bold" data-bs-toggle="modal" data-bs-target="#messageCheckModal">ম্যাসেজ চেক (Due SMS)</a></li>
        <li class="nav-item mb-2"><a href="#" class="nav-link text-info fw-bold" data-bs-toggle="modal" data-bs-target="#messageTemplateModal">মেসেজ টেমপ্লেট ও সেটিং</a></li>
        <li class="nav-item mt-5"><a href="<?= ROOT_URL ?>admin/logout" class="nav-link text-danger">লগআউট</a></li>
    </ul>
</div>