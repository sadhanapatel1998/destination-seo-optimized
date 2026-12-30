<?php /* 4 visa filing cards. Set $vf_class = "vf-grid-2" before including for a 2-column layout. */ ?>
<div class="vf-grid <?= isset($vf_class) ? $vf_class : '' ?>">
    <div class="vf-card">
        <img src="<?= $BASE ?>/assets/img/service/visa-1.png" alt="Professionals discussing visa documents around a table" width="550" height="336" loading="lazy" decoding="async">
        <span>Visa Eligibility &amp; Guidance</span>
    </div>
    <div class="vf-card">
        <img src="<?= $BASE ?>/assets/img/service/documentation.webp" alt="Passport and boarding passes being handed over at a travel desk" width="900" height="600" loading="lazy" decoding="async">
        <span>Documentation</span>
    </div>
    <div class="vf-card">
        <img src="<?= $BASE ?>/assets/img/service/visa-filling.png" alt="Visa consultants reviewing an application with a client" width="550" height="336" loading="lazy" decoding="async">
        <span>Visa Application Filing</span>
    </div>
    <div class="vf-card">
        <img src="<?= $BASE ?>/assets/img/service/interview.webp" alt="Student studying with a stack of books" width="550" height="336" loading="lazy" decoding="async">
        <span>Visa Interview Preparation</span>
    </div>
</div>
