<!DOCTYPE html>
<html lang="<?= current_lang() ?>" class="scroll-smooth">
<head>
  <?php include_once "includes/head.php"; ?>
</head>
<body class="min-h-screen flex flex-col bg-[#e8ecf1] with-navbar">

  <!-- ===== NAVBAR FIXE ===== -->
  <?php include_once "includes/header.php"; ?>

  <main class="flex-grow py-12 lg:py-24 px-4">
    <div class="max-w-7xl mx-auto">
      <div class="text-center mb-16 animate-fade-up">
        <h1 class="text-4xl lg:text-6xl font-bold text-slate-900 mb-2"><?= t('Rejoignez StarTech Academy') ?></h1>
        <p class="text-indigo-600 font-bold tracking-widest uppercase text-sm mb-6">The Future Belongs to Us</p>
        <p class="text-slate-500 text-lg max-w-2xl mx-auto"><?= t('Prestations informatiques et formations NTIC à Douala, au Cameroun. Confiez-nous vos projets logiciels, réseaux, maintenance et énergies renouvelables, ou formez-vous aux métiers de demain.') ?></p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        <div class="lg:col-span-4 space-y-8 animate-fade-up min-w-0">
          <div class="neu-card p-8">
            <h2 class="text-xl font-bold mb-8"><?= t('Nos Coordonnées') ?></h2>
            <div class="space-y-8">
              <div class="flex items-start gap-5">
                <div class="w-12 h-12 flex-shrink-0 neu-flat flex items-center justify-center text-indigo-600"><iconify-icon icon="lucide:mail" class="text-xl"></iconify-icon></div>
                <div><p class="text-sm text-slate-400 font-bold uppercase tracking-wider mb-1">Email</p><p class="text-slate-700 font-medium">startech.academy237@gmail.com</p></div>
              </div>
              <div class="flex items-start gap-5">
                <div class="w-12 h-12 flex-shrink-0 neu-flat flex items-center justify-center text-emerald-600"><iconify-icon icon="lucide:phone" class="text-xl"></iconify-icon></div>
                <div><p class="text-sm text-slate-400 font-bold uppercase tracking-wider mb-1"><?= t('Téléphone') ?></p><p class="text-slate-700 font-medium">+237 678 56 25 20<br>+237 6 96 16 81 05</p></div>
              </div>
              <div class="flex items-start gap-5">
                <div class="w-12 h-12 flex-shrink-0 neu-flat flex items-center justify-center text-[#25D366]"><iconify-icon icon="logos:whatsapp-icon" class="text-2xl"></iconify-icon></div>
                <div>
                  <p class="text-sm text-slate-400 font-bold uppercase tracking-wider mb-1">WhatsApp</p>
                  <p class="text-slate-700 font-medium mb-3">+237 6 96 16 81 05</p>
                  <a href="https://wa.me/237696168105" target="_blank" rel="noopener" class="neu-button inline-flex items-center gap-2 px-5 py-2.5 text-sm font-bold text-[#25D366]"><?= t('Écrire sur WhatsApp') ?> <iconify-icon icon="lucide:message-circle"></iconify-icon></a>
                </div>
              </div>
              <div class="flex items-start gap-5">
                <div class="w-12 h-12 flex-shrink-0 neu-flat flex items-center justify-center text-orange-600"><iconify-icon icon="lucide:map-pin" class="text-xl"></iconify-icon></div>
                <div><p class="text-sm text-slate-400 font-bold uppercase tracking-wider mb-1">Adresse</p><p class="text-slate-700 font-medium">Douala PK-11,<br>Cameroun</p></div>
              </div>
            </div>
          </div>
          <div class="neu-card p-8">
            <h2 class="text-xl font-bold mb-6"><?= t('Horaires') ?></h2>
            <div class="space-y-3 text-slate-600">
              <div class="flex justify-between"><span><?= t('Lundi - Vendredi') ?></span><span class="font-semibold">8h - 19h</span></div>
              <div class="flex justify-between"><span><?= t('Samedi') ?></span><span class="font-semibold">9h - 15h</span></div>
              <div class="flex justify-between"><span><?= t('Dimanche') ?></span><span class="font-semibold"><?= t('Fermé') ?></span></div>
            </div>
          </div>
        </div>

        <div class="lg:col-span-8 animate-fade-up delay-100 min-w-0">
          <div class="neu-card p-8 md:p-12">
            <h2 class="text-2xl font-bold mb-8"><?= t('Envoyez-nous un message') ?></h2>
            <?php if (flash_has('success')): ?>
              <div class="flash-msg mb-6 p-4 neu-card bg-emerald-50 border border-emerald-200">
                <div class="flex items-center gap-3 text-emerald-700">
                  <iconify-icon icon="lucide:check-circle" class="text-xl"></iconify-icon>
                  <span class="font-semibold"><?= flash_get('success') ?></span>
                </div>
              </div>
            <?php endif; ?>
            <?php if (flash_has('error')): ?>
              <div class="flash-msg mb-6 p-4 neu-card bg-red-50 border border-red-200">
                <div class="flex items-center gap-3 text-red-700">
                  <iconify-icon icon="lucide:alert-circle" class="text-xl"></iconify-icon>
                  <span class="font-semibold"><?= flash_get('error') ?></span>
                </div>
              </div>
            <?php endif; ?>
            <form action="<?= page_url('contact') ?>" method="post" class="grid grid-cols-1 md:grid-cols-2 gap-8">
              <?= csrf_field() ?>
              <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700"><?= t('Nom complet') ?></label>
                <input type="text" name="name" required placeholder="Jean Dupont" class="input w-full h-14 rounded-2xl p-4">
              </div>
              <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700"><?= t('Email professionnel') ?></label>
                <input type="email" name="email" required placeholder="jean@entreprise.com" class="input w-full h-14 rounded-2xl p-4">
              </div>
              <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700"><?= t('Téléphone') ?></label>
                <input type="tel" name="phone" placeholder="+237 6 00 00 00 00" class="input w-full h-14 rounded-2xl p-4">
              </div>
              <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700"><?= t("Domaines d'intérêt") ?></label>
                <div class="relative">
                  <select name="project_type" class="select w-full h-14 rounded-2xl px-4">
                    <option disabled selected><?= t('Choisir un département ou un service') ?></option>
                    <option>StarTech Software (<?= t('Développement d\'applications') ?>)</option>
                    <option>StarTech Network (<?= t('Réseaux') ?> &amp; <?= t('Sécurité') ?>)</option>
                    <option>StarTech Computer (<?= t('Maintenance informatique') ?>)</option>
                    <option>StarTech Energy (<?= t('Énergies renouvelables') ?>)</option>
                    <option>StarTech Training (<?= t('Formations NTIC') ?>)</option>
                  </select>
                  <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400"><iconify-icon icon="lucide:chevron-down"></iconify-icon></div>
                </div>
              </div>
              <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700"><?= t('Budget estimé') ?></label>
                <div class="relative">
                  <select name="budget" class="select w-full h-14 rounded-2xl px-4">
                    <option disabled selected><?= t('Tranche budgétaire') ?></option>
                    <option>&lt; 100 000 FCFA</option>
                    <option>100 000 - 500 000 FCFA</option>
                    <option>500 000 - 1 000 000 FCFA</option>
                    <option>1 000 000 FCFA +</option>
                  </select>
                  <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400"><iconify-icon icon="lucide:chevron-down"></iconify-icon></div>
                </div>
              </div>
              <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700"><?= t('Durée du programme') ?></label>
                <div class="relative">
                  <select name="timeline" class="select w-full h-14 rounded-2xl px-4">
                    <option disabled selected><?= t('Sélectionner la durée') ?></option>
                    <option><?= t('Court terme (Intensif)') ?></option>
                    <option><?= t('Moyen terme (6 mois)') ?></option>
                    <option><?= t('Long terme (Année académique)') ?></option>
                  </select>
                  <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400"><iconify-icon icon="lucide:chevron-down"></iconify-icon></div>
                </div>
              </div>
              <div class="md:col-span-2 space-y-2">
                <label class="block text-sm font-bold text-slate-700"><?= t('Détaillez votre besoin') ?></label>
                <textarea name="message" required rows="6" placeholder="<?= t('Décrivez votre projet en quelques mots...') ?>" class="textarea w-full rounded-2xl p-4"></textarea>
              </div>
              <div class="md:col-span-2 pt-4">
                <button type="submit" id="btn-submit-contact" class="neu-button w-full py-5 bg-indigo-600 text-white font-bold text-lg rounded-2xl flex items-center justify-center gap-3 transition-all hover:bg-indigo-700"><?= t('Envoyer ma demande') ?> <iconify-icon icon="lucide:send"></iconify-icon></button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- ===== CARTE GOOGLE MAPS ===== -->
        <div class="mt-16">
            <div class="neu-card overflow-hidden p-4">
                <div class="rounded-2xl overflow-hidden relative">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3979.8349944514944!2d9.775487579345715!3d4.054051800000024!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x10610dff769b283f%3A0x9b1f172f06dfa509!2sStarTech%20Academy!5e0!3m2!1sfr!2scm!4v1787154171954!5m2!1sfr!2scm"
                        class="w-full h-[420px] border-0"
                        style="border:0; filter: grayscale(20%) contrast(1.05);"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin"
                        title="Localisation de StarTech Academy"
                        aria-label="Carte Google Maps de StarTech Academy à Douala">
                    </iframe>
                </div>
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 px-4 py-5">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 flex-shrink-0 neu-flat flex items-center justify-center text-orange-600">
                            <iconify-icon icon="lucide:map-pin" class="text-xl"></iconify-icon>
                        </div>
                        <div>
                            <p class="text-sm text-slate-400 font-bold uppercase tracking-wider mb-1"><?= t('Adresse') ?></p>
                            <p class="text-slate-700 font-medium">Douala PK-11<br>Cameroun</p>
                        </div>
                    </div>
                    <a href="https://www.google.com/maps/search/?api=1&query=Douala+PK-11+Cameroun" target="_blank"
                       rel="noopener"
                       class="neu-button inline-flex items-center gap-2 px-6 py-3 font-bold text-indigo-600"><?= t('Itinéraire') ?>
                        <iconify-icon icon="lucide:navigation"></iconify-icon>
                    </a>
                </div>
            </div>
        </div>
    </div>
  </main>

  <!-- ===== BOUTON WHATSAPP FLOTTANT ===== -->
  <a href="https://wa.me/237696168105" target="_blank" rel="noopener" aria-label="<?= t('Discuter sur WhatsApp') ?>" class="whatsapp-float">
    <iconify-icon icon="logos:whatsapp-icon" class="text-3xl"></iconify-icon>
    <span class="hidden sm:inline"><?= t('Discuter sur WhatsApp') ?></span>
  </a>

  <!-- ===== FOOTER ===== -->
  <?php include_once "includes/footer.php"; ?>
</body>
</html>
