<?php
// help.php - Version 2026 avec Chatbot IA (multilingue)
session_start();

// ==================== GESTION DE LA LANGUE ====================
$langues_disponibles = ['fr', 'en', 'ru'];
$langue_par_defaut = 'fr';

if (isset($_GET['lang']) && in_array($_GET['lang'], $langues_disponibles)) {
    $_SESSION['lang'] = $_GET['lang'];
}
$langue = $_SESSION['lang'] ?? $langue_par_defaut;

// ==================== TRADUCTIONS ====================
$traductions = [
    'fr' => [
        // Page
        'page_title' => 'Medeval 2026 - Centre d\'Aide & Chatbot',
        'header_badge' => '💬 Assistance 24/7',
        'page_title_h1' => 'Centre d\'Aide Medeval',
        'page_subtitle' => 'Notre assistant virtuel est là pour répondre à toutes vos questions',
        // Header / Navigation
        'logo_text' => 'Medeval',
        'nav_accueil' => 'Accueil',
        'nav_services' => 'Services',
        'nav_aide' => 'Aide',
        'greeting' => 'Bonjour, <strong>%s</strong>',
        'greeting_center' => 'Centre: <strong>%s</strong>',
        'greeting_admin' => '<strong>Administrateur</strong>',
        'btn_profil' => 'Profil',
        'btn_mon_espace' => 'Mon Espace',
        'btn_administration' => 'Administration',
        'btn_deconnexion' => 'Déconnexion',
        'btn_connexion' => 'Connexion',
        'btn_inscription' => 'Inscription',
        // FAQ
        'faq_title' => 'Questions Fréquentes',
        'faq_q1' => '📅 Comment prendre un rendez-vous ?',
        'faq_a1' => "Pour prendre un rendez-vous :<br><ol><li>Connectez-vous à votre compte patient</li><li>Recherchez un centre de santé dans l'onglet \"Centres de Santé\"</li><li>Cliquez sur \"Prendre rendez-vous\" sur la carte du centre</li><li>Sélectionnez une date et heure disponibles</li><li>Confirmez votre rendez-vous</li></ol><p style='margin-top: 0.5rem;'>✅ Vous recevrez une confirmation par notification.</p>",
        'faq_q2' => '🏥 Comment créer un compte centre de santé ?',
        'faq_a2' => "Pour créer un compte centre de santé :<br><ol><li>Rendez-vous sur la page d'inscription des centres</li><li>Remplissez le formulaire avec les informations de votre centre</li><li>Téléchargez les documents requis</li><li>Attendez la validation par notre équipe (24-48h)</li></ol><p style='margin-top: 0.5rem;'>⏳ Une fois validé, vous pourrez gérer vos rendez-vous.</p>",
        'faq_q3' => '👤 Comment modifier mes informations personnelles ?',
        'faq_a3' => "Pour modifier vos informations :<br><ul><li><strong>Patients :</strong> Allez dans \"Mon Profil\" depuis votre tableau de bord</li><li><strong>Centres :</strong> Accédez à \"Mon Profil Centre\" dans l'espace administration</li><li><strong>Administrateurs :</strong> Utilisez la page \"Profil Admin\"</li></ul>",
        'faq_q4' => '🔑 Que faire en cas d\'oubli de mot de passe ?',
        'faq_a4' => "Utilisez le formulaire de réinitialisation ci-dessous. Vous recevrez un lien par email pour créer un nouveau mot de passe.<br><p style='margin-top: 0.5rem;'>🔒 Le lien est valable 1 heure pour des raisons de sécurité.</p>",
        'faq_q5' => '❌ Comment annuler un rendez-vous ?',
        'faq_a5' => "Pour annuler un rendez-vous :<br><ol><li>Connectez-vous à votre compte</li><li>Allez dans \"Mes Rendez-vous\"</li><li>Trouvez le rendez-vous à annuler</li><li>Cliquez sur \"Annuler\"</li><li>Confirmez l'annulation</li></ol><p><strong>Note :</strong> L'annulation doit être faite au moins 24h à l'avance.</p>",
        // Chatbot
        'chatbot_title' => 'Assistant Virtuel',
        'chatbot_subtitle' => 'Posez votre question • Réponse instantanée',
        'chatbot_welcome' => 'Bonjour ! Je suis l\'assistant virtuel de Medeval. Comment puis-je vous aider aujourd\'hui ?',
        'chatbot_placeholder' => 'Posez votre question...',
        'suggestion_rdv' => '📅 Prendre RDV',
        'suggestion_centre' => '🏥 Inscription centre',
        'suggestion_password' => '🔑 Mot de passe',
        'suggestion_avis' => '⭐ Donner avis',
        // Base de connaissances du chatbot
        'kb_rdv' => "Pour prendre un rendez-vous :\n1. Connectez-vous à votre compte patient\n2. Allez dans l'onglet \"Services\"\n3. Choisissez un centre de santé\n4. Cliquez sur \"Prendre rendez-vous\"\n5. Sélectionnez une date et confirmez",
        'kb_inscription_centre' => "Pour créer un compte centre de santé :\n1. Allez dans l'onglet \"Inscription Centre\"\n2. Remplissez le formulaire (nom, adresse, téléphone, email, spécialité)\n3. Téléchargez votre logo (optionnel)\n4. Choisissez un mot de passe\n5. Votre inscription sera validée par un administrateur sous 24-48h",
        'kb_mdp_oublie' => "Si vous avez oublié votre mot de passe :\n1. Utilisez le formulaire \"Mot de passe oublié\" ci-dessous\n2. Sélectionnez votre type de compte\n3. Entrez votre adresse email\n4. Vous recevrez un lien de réinitialisation par email\n5. Cliquez sur le lien pour créer un nouveau mot de passe",
        'kb_donner_avis' => "Pour donner votre avis :\n1. Connectez-vous à votre compte patient\n2. Allez dans l'onglet \"Services\"\n3. Cliquez sur \"Donner un Avis\"\n4. Sélectionnez le rendez-vous concerné\n5. Écrivez votre commentaire\n6. Votre avis sera validé par un administrateur avant publication",
        'kb_annuler_rdv' => "Pour annuler un rendez-vous :\n1. Connectez-vous à votre compte\n2. Allez dans \"Mes Rendez-vous\"\n3. Trouvez le rendez-vous à annuler\n4. Cliquez sur \"Annuler\"\n5. Confirmez l'annulation\n\n⚠️ L'annulation doit être faite au moins 24h à l'avance.",
        'kb_modifier_profil' => "Pour modifier vos informations personnelles :\n- Patients : Allez dans \"Mon Profil\" depuis votre tableau de bord\n- Centres : Allez dans \"Mon Profil Centre\" dans l'espace administration\n- Admins : Utilisez la page \"Profil Admin\"",
        'kb_code_confirmation' => "Le code de confirmation est un code à 6 caractères (lettres majuscules et chiffres) que vous recevez par notification après la validation de votre rendez-vous par le centre de santé.",
        'kb_bonjour' => 'Bonjour ! Comment puis-je vous aider aujourd\'hui ?',
        'kb_merci' => 'Je vous en prie ! N\'hésitez pas si vous avez d\'autres questions.',
        'kb_aide' => "Je peux vous aider sur :\n- Prise de rendez-vous\n- Inscription centre de santé\n- Mot de passe oublié\n- Donner un avis\n- Annulation de rendez-vous\n- Modification de profil\n\nPosez votre question !",
        'kb_default' => "Je n'ai pas compris votre question. Voici ce que je peux vous expliquer :\n- Prendre rendez-vous\n- Inscription centre de santé\n- Mot de passe oublié\n- Donner un avis\n- Annuler un rendez-vous\n\nPouvez-vous reformuler ?",
        // Formulaire de réinitialisation
        'reset_title' => '🔒 Mot de passe oublié',
        'account_type' => 'Type de compte',
        'select_type' => 'Sélectionnez',
        'patient_option' => 'Patient',
        'centre_option' => 'Centre de santé',
        'admin_option' => 'Administrateur',
        'email_label' => 'Adresse email',
        'email_placeholder' => 'votre@email.com',
        'send_link' => 'Envoyer le lien',
        'reset_success' => 'Un email de réinitialisation a été envoyé à %s. <br><strong>Lien de test :</strong> <a href="%s" style="color: #7C3AED;">%s</a><br><small>En production, ce lien serait envoyé par email.</small>',
        'error_empty_email' => 'Veuillez entrer votre adresse email.',
        'error_invalid_email' => 'L\'adresse email n\'est pas valide.',
        'error_account_not_found' => 'Aucun compte trouvé avec cette adresse email.',
        'error_technical' => 'Erreur: ',
        // Contact
        'contact_title' => 'Nous Contacter',
        'contact_email_title' => 'Email',
        'contact_email' => 'support@medeval.com',
        'contact_email_hours' => 'Réponse sous 24h',
        'contact_phone_title' => 'Téléphone',
        'contact_phone' => '01 23 45 67 89',
        'contact_phone_hours' => 'Lun-Ven: 9h-18h',
        'contact_chat_title' => 'Chat en direct',
        'contact_chat' => 'Disponible 24h/24',
        'contact_chat_desc' => 'Assistant virtuel',
        'contact_address_title' => 'Adresse',
        'contact_address' => '123 Avenue de la Santé',
        'contact_address_city' => '75001 Paris',
        // Footer
        'footer_medeval' => 'Medeval',
        'footer_accueil' => 'Accueil',
        'footer_a_propos' => 'À propos',
        'footer_services' => 'Services',
        'footer_compte' => 'Compte',
        'footer_connexion_patient' => 'Connexion Patient',
        'footer_connexion_centre' => 'Connexion Centre',
        'footer_connexion_admin' => 'Connexion Admin',
        'footer_aide' => 'Aide',
        'footer_centre_aide' => 'Centre d\'aide',
        'footer_faq' => 'FAQ',
        'footer_contact' => 'Contact',
        'footer_copyright' => '© 2026 Medeval - Version 2026.1.0 | Tous droits réservés',
    ],
    'en' => [
        'page_title' => 'Medeval 2026 - Help Center & Chatbot',
        'header_badge' => '💬 24/7 Support',
        'page_title_h1' => 'Medeval Help Center',
        'page_subtitle' => 'Our virtual assistant is here to answer all your questions',
        'logo_text' => 'Medeval',
        'nav_accueil' => 'Home',
        'nav_services' => 'Services',
        'nav_aide' => 'Help',
        'greeting' => 'Hello, <strong>%s</strong>',
        'greeting_center' => 'Center: <strong>%s</strong>',
        'greeting_admin' => '<strong>Administrator</strong>',
        'btn_profil' => 'Profile',
        'btn_mon_espace' => 'My Space',
        'btn_administration' => 'Admin',
        'btn_deconnexion' => 'Logout',
        'btn_connexion' => 'Login',
        'btn_inscription' => 'Sign up',
        'faq_title' => 'Frequently Asked Questions',
        'faq_q1' => '📅 How to book an appointment?',
        'faq_a1' => "To book an appointment:<br><ol><li>Log in to your patient account</li><li>Search for a health center in the \"Health Centers\" tab</li><li>Click \"Book appointment\" on the center card</li><li>Select an available date and time</li><li>Confirm your appointment</li></ol><p style='margin-top: 0.5rem;'>✅ You will receive a confirmation notification.</p>",
        'faq_q2' => '🏥 How to create a health center account?',
        'faq_a2' => "To create a health center account:<br><ol><li>Go to the center registration page</li><li>Fill in the form with your center's information</li><li>Upload required documents</li><li>Wait for validation by our team (24-48h)</li></ol><p style='margin-top: 0.5rem;'>⏳ Once validated, you can manage your appointments.</p>",
        'faq_q3' => '👤 How to edit my personal information?',
        'faq_a3' => "To edit your information:<br><ul><li><strong>Patients:</strong> Go to \"My Profile\" from your dashboard</li><li><strong>Centers:</strong> Go to \"My Center Profile\" in the admin space</li><li><strong>Administrators:</strong> Use the \"Admin Profile\" page</li></ul>",
        'faq_q4' => '🔑 What to do if I forgot my password?',
        'faq_a4' => "Use the reset form below. You will receive a link by email to create a new password.<br><p style='margin-top: 0.5rem;'>🔒 The link is valid for 1 hour for security reasons.</p>",
        'faq_q5' => '❌ How to cancel an appointment?',
        'faq_a5' => "To cancel an appointment:<br><ol><li>Log in to your account</li><li>Go to \"My Appointments\"</li><li>Find the appointment to cancel</li><li>Click \"Cancel\"</li><li>Confirm cancellation</li></ol><p><strong>Note:</strong> Cancellation must be made at least 24h in advance.</p>",
        'chatbot_title' => 'Virtual Assistant',
        'chatbot_subtitle' => 'Ask your question • Instant answer',
        'chatbot_welcome' => 'Hello! I am the Medeval virtual assistant. How can I help you today?',
        'chatbot_placeholder' => 'Ask your question...',
        'suggestion_rdv' => '📅 Book appointment',
        'suggestion_centre' => '🏥 Center sign up',
        'suggestion_password' => '🔑 Password',
        'suggestion_avis' => '⭐ Give review',
        'kb_rdv' => "To book an appointment:\n1. Log in to your patient account\n2. Go to the \"Services\" tab\n3. Choose a health center\n4. Click \"Book appointment\"\n5. Select a date and confirm",
        'kb_inscription_centre' => "To create a health center account:\n1. Go to the \"Center Registration\" tab\n2. Fill in the form (name, address, phone, email, specialty)\n3. Upload your logo (optional)\n4. Choose a password\n5. Your registration will be validated by an administrator within 24-48h",
        'kb_mdp_oublie' => "If you forgot your password:\n1. Use the \"Forgot Password\" form below\n2. Select your account type\n3. Enter your email address\n4. You will receive a reset link by email\n5. Click the link to create a new password",
        'kb_donner_avis' => "To give your review:\n1. Log in to your patient account\n2. Go to the \"Services\" tab\n3. Click \"Give a Review\"\n4. Select the appointment concerned\n5. Write your comment\n6. Your review will be validated by an administrator before publication",
        'kb_annuler_rdv' => "To cancel an appointment:\n1. Log in to your account\n2. Go to \"My Appointments\"\n3. Find the appointment to cancel\n4. Click \"Cancel\"\n5. Confirm cancellation\n\n⚠️ Cancellation must be made at least 24h in advance.",
        'kb_modifier_profil' => "To edit your personal information:\n- Patients: Go to \"My Profile\" from your dashboard\n- Centers: Go to \"My Center Profile\" in the admin space\n- Admins: Use the \"Admin Profile\" page",
        'kb_code_confirmation' => "The confirmation code is a 6-character code (uppercase letters and numbers) that you receive by notification after your appointment is validated by the health center.",
        'kb_bonjour' => 'Hello! How can I help you today?',
        'kb_merci' => 'You\'re welcome! Feel free to ask if you have any other questions.',
        'kb_aide' => "I can help you with:\n- Booking an appointment\n- Health center registration\n- Forgotten password\n- Giving a review\n- Canceling an appointment\n- Profile modification\n\nAsk your question!",
        'kb_default' => "I didn't understand your question. Here's what I can explain:\n- Book an appointment\n- Health center registration\n- Forgotten password\n- Give a review\n- Cancel an appointment\n\nCan you rephrase?",
        'reset_title' => '🔒 Forgot Password',
        'account_type' => 'Account type',
        'select_type' => 'Select',
        'patient_option' => 'Patient',
        'centre_option' => 'Health center',
        'admin_option' => 'Administrator',
        'email_label' => 'Email address',
        'email_placeholder' => 'your@email.com',
        'send_link' => 'Send link',
        'reset_success' => 'A reset email has been sent to %s. <br><strong>Test link:</strong> <a href="%s" style="color: #7C3AED;">%s</a><br><small>In production, this link would be sent by email.</small>',
        'error_empty_email' => 'Please enter your email address.',
        'error_invalid_email' => 'The email address is invalid.',
        'error_account_not_found' => 'No account found with this email address.',
        'error_technical' => 'Error: ',
        'contact_title' => 'Contact Us',
        'contact_email_title' => 'Email',
        'contact_email' => 'support@medeval.com',
        'contact_email_hours' => 'Reply within 24h',
        'contact_phone_title' => 'Phone',
        'contact_phone' => '01 23 45 67 89',
        'contact_phone_hours' => 'Mon-Fri: 9am-6pm',
        'contact_chat_title' => 'Live chat',
        'contact_chat' => 'Available 24/7',
        'contact_chat_desc' => 'Virtual assistant',
        'contact_address_title' => 'Address',
        'contact_address' => '123 Health Avenue',
        'contact_address_city' => '75001 Paris',
        'footer_medeval' => 'Medeval',
        'footer_accueil' => 'Home',
        'footer_a_propos' => 'About',
        'footer_services' => 'Services',
        'footer_compte' => 'Account',
        'footer_connexion_patient' => 'Patient Login',
        'footer_connexion_centre' => 'Center Login',
        'footer_connexion_admin' => 'Admin Login',
        'footer_aide' => 'Help',
        'footer_centre_aide' => 'Help Center',
        'footer_faq' => 'FAQ',
        'footer_contact' => 'Contact',
        'footer_copyright' => '© 2026 Medeval - Version 2026.1.0 | All rights reserved',
    ],
    'ru' => [
        'page_title' => 'Medeval 2026 - Центр помощи и чат-бот',
        'header_badge' => '💬 Поддержка 24/7',
        'page_title_h1' => 'Центр помощи Medeval',
        'page_subtitle' => 'Наш виртуальный помощник готов ответить на все ваши вопросы',
        'logo_text' => 'Medeval',
        'nav_accueil' => 'Главная',
        'nav_services' => 'Услуги',
        'nav_aide' => 'Помощь',
        'greeting' => 'Здравствуйте, <strong>%s</strong>',
        'greeting_center' => 'Центр: <strong>%s</strong>',
        'greeting_admin' => '<strong>Администратор</strong>',
        'btn_profil' => 'Профиль',
        'btn_mon_espace' => 'Мой кабинет',
        'btn_administration' => 'Администрирование',
        'btn_deconnexion' => 'Выход',
        'btn_connexion' => 'Войти',
        'btn_inscription' => 'Регистрация',
        'faq_title' => 'Часто задаваемые вопросы',
        'faq_q1' => '📅 Как записаться на прием?',
        'faq_a1' => "Для записи на прием:<br><ol><li>Войдите в свой аккаунт пациента</li><li>Найдите медицинский центр во вкладке \"Медицинские центры\"</li><li>Нажмите \"Записаться\" на карточке центра</li><li>Выберите доступную дату и время</li><li>Подтвердите запись</li></ol><p style='margin-top: 0.5rem;'>✅ Вы получите уведомление с подтверждением.</p>",
        'faq_q2' => '🏥 Как создать учетную запись медицинского центра?',
        'faq_a2' => "Для создания учетной записи центра:<br><ol><li>Перейдите на страницу регистрации центров</li><li>Заполните форму информацией о вашем центре</li><li>Загрузите необходимые документы</li><li>Дождитесь проверки нашей командой (24-48 ч)</li></ol><p style='margin-top: 0.5rem;'>⏳ После подтверждения вы сможете управлять записями.</p>",
        'faq_q3' => '👤 Как изменить личную информацию?',
        'faq_a3' => "Для изменения информации:<br><ul><li><strong>Пациенты:</strong> Перейдите в \"Мой профиль\" на панели управления</li><li><strong>Центры:</strong> Перейдите в \"Профиль центра\" в административной панели</li><li><strong>Администраторы:</strong> Используйте страницу \"Профиль администратора\"</li></ul>",
        'faq_q4' => '🔑 Что делать, если забыл пароль?',
        'faq_a4' => "Используйте форму сброса пароля ниже. Вы получите ссылку на email для создания нового пароля.<br><p style='margin-top: 0.5rem;'>🔒 Ссылка действительна 1 час по соображениям безопасности.</p>",
        'faq_q5' => '❌ Как отменить запись?',
        'faq_a5' => "Для отмены записи:<br><ol><li>Войдите в свой аккаунт</li><li>Перейдите в \"Мои записи\"</li><li>Найдите запись для отмены</li><li>Нажмите \"Отменить\"</li><li>Подтвердите отмену</li></ol><p><strong>Примечание:</strong> Отмена должна быть произведена не менее чем за 24 часа.</p>",
        'chatbot_title' => 'Виртуальный помощник',
        'chatbot_subtitle' => 'Задайте вопрос • Мгновенный ответ',
        'chatbot_welcome' => 'Здравствуйте! Я виртуальный помощник Medeval. Чем могу помочь сегодня?',
        'chatbot_placeholder' => 'Задайте вопрос...',
        'suggestion_rdv' => '📅 Запись на прием',
        'suggestion_centre' => '🏥 Регистрация центра',
        'suggestion_password' => '🔑 Пароль',
        'suggestion_avis' => '⭐ Оставить отзыв',
        'kb_rdv' => "Для записи на прием:\n1. Войдите в свой аккаунт пациента\n2. Перейдите во вкладку \"Услуги\"\n3. Выберите медицинский центр\n4. Нажмите \"Записаться\"\n5. Выберите дату и подтвердите",
        'kb_inscription_centre' => "Для создания учетной записи центра:\n1. Перейдите во вкладку \"Регистрация центра\"\n2. Заполните форму (название, адрес, телефон, email, специализация)\n3. Загрузите логотип (необязательно)\n4. Выберите пароль\n5. Ваша регистрация будет проверена администратором в течение 24-48 ч",
        'kb_mdp_oublie' => "Если вы забыли пароль:\n1. Используйте форму \"Забыли пароль\" ниже\n2. Выберите тип учетной записи\n3. Введите адрес email\n4. Вы получите ссылку для сброса пароля по email\n5. Перейдите по ссылке, чтобы создать новый пароль",
        'kb_donner_avis' => "Чтобы оставить отзыв:\n1. Войдите в свой аккаунт пациента\n2. Перейдите во вкладку \"Услуги\"\n3. Нажмите \"Оставить отзыв\"\n4. Выберите соответствующую запись\n5. Напишите комментарий\n6. Ваш отзыв будет проверен администратором перед публикацией",
        'kb_annuler_rdv' => "Для отмены записи:\n1. Войдите в свой аккаунт\n2. Перейдите в \"Мои записи\"\n3. Найдите запись для отмены\n4. Нажмите \"Отменить\"\n5. Подтвердите отмену\n\n⚠️ Отмена должна быть произведена не менее чем за 24 часа.",
        'kb_modifier_profil' => "Для изменения личной информации:\n- Пациенты: Перейдите в \"Мой профиль\" на панели управления\n- Центры: Перейдите в \"Профиль центра\" в административной панели\n- Администраторы: Используйте страницу \"Профиль администратора\"",
        'kb_code_confirmation' => "Код подтверждения — это 6-символьный код (заглавные буквы и цифры), который вы получаете по уведомлению после подтверждения записи медицинским центром.",
        'kb_bonjour' => 'Здравствуйте! Чем могу помочь сегодня?',
        'kb_merci' => 'Пожалуйста! Не стесняйтесь обращаться, если у вас есть другие вопросы.',
        'kb_aide' => "Я могу помочь вам с:\n- Запись на прием\n- Регистрация медицинского центра\n- Забытый пароль\n- Оставить отзыв\n- Отмена записи\n- Изменение профиля\n\nЗадайте вопрос!",
        'kb_default' => "Я не понял ваш вопрос. Вот что я могу объяснить:\n- Запись на прием\n- Регистрация медицинского центра\n- Забытый пароль\n- Оставить отзыв\n- Отмена записи\n\nМожете переформулировать?",
        'reset_title' => '🔒 Забыли пароль',
        'account_type' => 'Тип учетной записи',
        'select_type' => 'Выберите',
        'patient_option' => 'Пациент',
        'centre_option' => 'Медицинский центр',
        'admin_option' => 'Администратор',
        'email_label' => 'Email',
        'email_placeholder' => 'ваш@email.com',
        'send_link' => 'Отправить ссылку',
        'reset_success' => 'Письмо для сброса пароля отправлено на %s. <br><strong>Тестовая ссылка:</strong> <a href="%s" style="color: #7C3AED;">%s</a><br><small>В рабочей версии эта ссылка была бы отправлена по email.</small>',
        'error_empty_email' => 'Пожалуйста, введите адрес email.',
        'error_invalid_email' => 'Некорректный адрес email.',
        'error_account_not_found' => 'Учетная запись с таким email не найдена.',
        'error_technical' => 'Ошибка: ',
        'contact_title' => 'Связаться с нами',
        'contact_email_title' => 'Email',
        'contact_email' => 'support@medeval.com',
        'contact_email_hours' => 'Ответ в течение 24 ч',
        'contact_phone_title' => 'Телефон',
        'contact_phone' => '01 23 45 67 89',
        'contact_phone_hours' => 'Пн-Пт: 9:00-18:00',
        'contact_chat_title' => 'Онлайн-чат',
        'contact_chat' => 'Доступен 24/7',
        'contact_chat_desc' => 'Виртуальный помощник',
        'contact_address_title' => 'Адрес',
        'contact_address' => '123 Авеню де ла Санте',
        'contact_address_city' => '75001 Париж',
        'footer_medeval' => 'Medeval',
        'footer_accueil' => 'Главная',
        'footer_a_propos' => 'О нас',
        'footer_services' => 'Услуги',
        'footer_compte' => 'Аккаунт',
        'footer_connexion_patient' => 'Вход пациента',
        'footer_connexion_centre' => 'Вход центра',
        'footer_connexion_admin' => 'Вход администратора',
        'footer_aide' => 'Помощь',
        'footer_centre_aide' => 'Центр помощи',
        'footer_faq' => 'Часто задаваемые вопросы',
        'footer_contact' => 'Контакты',
        'footer_copyright' => '© 2026 Medeval - Версия 2026.1.0 | Все права защищены',
    ],
];

function __($key) {
    global $traductions, $langue;
    return $traductions[$langue][$key] ?? $traductions['fr'][$key] ?? $key;
}

function add_lang_param($url) {
    global $langue, $langue_par_defaut;
    $separator = (strpos($url, '?') === false) ? '?' : '&';
    if (strpos($url, 'lang=') !== false) {
        return preg_replace('/([?&])lang=[^&]*/', '$1lang=' . $langue, $url);
    } else {
        return $url . $separator . 'lang=' . $langue;
    }
}

// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "medeval";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // Gérer l'erreur silencieusement
}

// Vérifier si l'utilisateur est connecté
$utilisateur_connecte = false;
$utilisateur_nom = null;

if (isset($_SESSION['utilisateur_id'])) {
    $utilisateur_connecte = true;
    $utilisateur_nom = $_SESSION['utilisateur_nom'];
}

// Vérifier si un centre est connecté
$centre_connecte = false;
$centre_nom = null;

if (isset($_SESSION['centre_logged_in'])) {
    $centre_connecte = true;
    $centre_nom = $_SESSION['centre_nom'];
}

// Vérifier si l'admin est connecté
$admin_connecte = false;
if (isset($_SESSION['admin_logged_in'])) {
    $admin_connecte = true;
}

// Traitement de la déconnexion
if (isset($_GET['deconnexion'])) {
    session_destroy();
    header("Location: " . add_lang_param("index.php"));
    exit();
}

// Traitement de la demande de réinitialisation de mot de passe
$message_reset = "";
$message_type_reset = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['demande_reset'])) {
    $email = trim($_POST['email']);
    $type_compte = $_POST['type_compte'];
    
    if (empty($email)) {
        $message_reset = __('error_empty_email');
        $message_type_reset = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message_reset = __('error_invalid_email');
        $message_type_reset = "error";
    } else {
        try {
            if ($type_compte == 'patient') {
                $stmt = $conn->prepare("SELECT id, nom FROM patients WHERE email = :email");
            } elseif ($type_compte == 'centre') {
                $stmt = $conn->prepare("SELECT id, nom FROM centres_sante WHERE email = :email");
            } else {
                $stmt = $conn->prepare("SELECT id, nom FROM administrateurs WHERE email = :email");
            }
            
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($utilisateur) {
                $token = bin2hex(random_bytes(32));
                $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
                
                $stmt = $conn->prepare("INSERT INTO password_resets (email, token, type_compte, expires_at) VALUES (:email, :token, :type_compte, :expires_at)");
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':token', $token);
                $stmt->bindParam(':type_compte', $type_compte);
                $stmt->bindParam(':expires_at', $expires);
                $stmt->execute();
                
                $reset_link = "http://" . $_SERVER['HTTP_HOST'] . "/reset_password.php?token=" . $token . "&type=" . $type_compte;
                
                $message_reset = sprintf(__('reset_success'), $email, $reset_link, $reset_link);
                $message_type_reset = "success";
                
            } else {
                $message_reset = __('error_account_not_found');
                $message_type_reset = "error";
            }
        } catch(PDOException $e) {
            $message_reset = __('error_technical') . $e->getMessage();
            $message_type_reset = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?php echo $langue; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __('page_title'); ?></title>
    <style>
        /* ===== VARIABLES 2026 ===== */
        :root {
            --primary: #7C3AED;
            --primary-light: #9F7AEA;
            --primary-dark: #5B21B6;
            --secondary: #10B981;
            --secondary-light: #34D399;
            --secondary-dark: #059669;
            --accent: #F59E0B;
            --accent-light: #FBBF24;
            --accent-dark: #D97706;
            --danger: #EF4444;
            --warning: #F59E0B;
            --info: #3B82F6;
            --dark: #1F2937;
            --darker: #111827;
            --light: #F9FAFB;
            --lighter: #FFFFFF;
            --gray-100: #F3F4F6;
            --gray-200: #E5E7EB;
            --gray-300: #D1D5DB;
            --gray-400: #9CA3AF;
            --gray-500: #6B7280;
            --gray-600: #4B5563;
            --gray-700: #374151;
            --gray-800: #1F2937;
            --gray-900: #111827;
            --glass: rgba(255, 255, 255, 0.9);
            --glass-border: rgba(124, 58, 237, 0.1);
            --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --shadow-xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            --shadow-2xl: 0 35px 60px -15px rgba(0, 0, 0, 0.3);
            --shadow-inner: inset 0 2px 4px 0 rgba(0, 0, 0, 0.06);
            --shadow-outline: 0 0 0 3px rgba(124, 58, 237, 0.5);
            --gradient-primary: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            --gradient-primary-reverse: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            --gradient-accent: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            --gradient-danger: linear-gradient(135deg, var(--danger) 0%, #F87171 100%);
            --gradient-dark: linear-gradient(135deg, var(--dark) 0%, var(--darker) 100%);
            --gradient-light: linear-gradient(135deg, var(--light) 0%, var(--lighter) 100%);
            --gradient-glass: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
            --blur: blur(10px);
            --border-radius-sm: 0.5rem;
            --border-radius-md: 1rem;
            --border-radius-lg: 1.5rem;
            --border-radius-xl: 2rem;
            --border-radius-2xl: 3rem;
            --border-radius-full: 9999px;
            --transition-fast: 0.2s ease;
            --transition-normal: 0.3s ease;
            --transition-slow: 0.5s ease;
            --transition-bounce: 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            width: 100%;
            overflow-x: hidden;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--lighter);
            min-height: 100vh;
            color: var(--gray-800);
            line-height: 1.6;
            overflow-y: auto;
            position: relative;
        }

        /* ===== BACKGROUND ANIMÉ ===== */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .bg-gradient {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            opacity: 0.5;
        }

        .bg-circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(124, 58, 237, 0.05);
            backdrop-filter: var(--blur);
            border: 1px solid rgba(124, 58, 237, 0.1);
            animation: float 20s infinite ease-in-out;
        }

        .bg-circle:nth-child(1) {
            width: 600px;
            height: 600px;
            top: -200px;
            left: -200px;
            background: rgba(124, 58, 237, 0.03);
            animation-delay: 0s;
        }

        .bg-circle:nth-child(2) {
            width: 500px;
            height: 500px;
            bottom: -150px;
            right: -150px;
            background: rgba(16, 185, 129, 0.03);
            animation-delay: 5s;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-30px, 30px) rotate(240deg); }
        }

        /* ===== HEADER 2026 ===== */
        .header {
            background: var(--glass);
            backdrop-filter: var(--blur);
            -webkit-backdrop-filter: var(--blur);
            border-bottom: 1px solid var(--glass-border);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow-lg);
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: var(--gradient-primary);
            border-radius: var(--border-radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
            transform: rotate(-5deg);
            transition: var(--transition-bounce);
            box-shadow: var(--shadow-lg);
            animation: pulse 3s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1) rotate(-5deg); }
            50% { transform: scale(1.1) rotate(-5deg); }
        }

        .logo:hover .logo-icon {
            transform: rotate(0deg) scale(1.1);
        }

        .logo-text {
            font-size: 1.8rem;
            font-weight: 700;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .nav-link {
            color: var(--gray-600);
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius-full);
            transition: var(--transition-normal);
        }

        .nav-link:hover {
            color: var(--primary);
            background: rgba(124, 58, 237, 0.05);
        }

        .nav-link.active {
            background: var(--gradient-primary);
            color: white;
            box-shadow: var(--shadow-md);
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .user-greeting {
            color: var(--gray-600);
            font-weight: 500;
        }

        .user-greeting strong {
            color: var(--primary);
        }

        .btn {
            padding: 0.6rem 1.5rem;
            border-radius: var(--border-radius-full);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition-bounce);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: none;
            font-size: 0.95rem;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
            z-index: -1;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: var(--shadow-xl);
        }

        .btn:active {
            transform: translateY(0) scale(0.98);
        }

        .btn-primary {
            background: var(--gradient-primary);
            color: white;
        }

        .btn-secondary {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .btn-secondary:hover {
            background: var(--gradient-primary);
            color: white;
            border-color: transparent;
        }

        .btn-danger {
            background: var(--gradient-danger);
            color: white;
        }

        /* ===== LANGUAGE SWITCHER ===== */
        .lang-switcher {
            display: flex;
            gap: 0.5rem;
            margin-left: 1rem;
            padding-left: 1rem;
            border-left: 1px solid var(--gray-300);
        }
        .lang-link {
            text-decoration: none;
            font-weight: 600;
            padding: 0.25rem 0.5rem;
            border-radius: var(--border-radius-full);
            transition: var(--transition-normal);
            color: var(--gray-600);
        }
        .lang-link.active {
            background: var(--gradient-primary);
            color: white;
        }
        .lang-link:hover:not(.active) {
            background: rgba(124, 58, 237, 0.1);
            color: var(--primary);
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            max-width: 1200px;
            margin: 3rem auto;
            padding: 0 2rem;
            animation: fadeInUp 0.8s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }

        .page-header p {
            color: var(--gray-500);
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        .header-badge {
            display: inline-block;
            background: rgba(124, 58, 237, 0.1);
            color: var(--primary);
            padding: 0.3rem 1rem;
            border-radius: var(--border-radius-full);
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        /* ===== CHATBOT STYLES ===== */
        .chat-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 3rem;
        }

        @media (max-width: 768px) {
            .chat-container {
                grid-template-columns: 1fr;
            }
        }

        /* FAQ Section */
        .faq-section {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-2xl);
            padding: 2rem;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-lg);
            height: fit-content;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--gray-200);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .faq-item {
            margin-bottom: 1rem;
            border: 1px solid var(--gray-200);
            border-radius: var(--border-radius-lg);
            overflow: hidden;
            transition: var(--transition-normal);
        }

        .faq-item:hover {
            border-color: var(--primary-light);
            box-shadow: var(--shadow-md);
        }

        .faq-question {
            background: var(--light);
            padding: 1.2rem 1.5rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--gray-800);
            transition: var(--transition-normal);
        }

        .faq-question:hover {
            background: rgba(124, 58, 237, 0.05);
            color: var(--primary);
        }

        .faq-question .icon {
            font-size: 1.2rem;
            transition: var(--transition-bounce);
        }

        .faq-item.active .faq-question .icon {
            transform: rotate(180deg);
        }

        .faq-answer {
            padding: 0 1.5rem;
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
            background: var(--lighter);
            color: var(--gray-600);
        }

        .faq-item.active .faq-answer {
            padding: 1.5rem;
            max-height: 500px;
            border-top: 1px solid var(--gray-200);
        }

        .faq-answer ol, .faq-answer ul {
            padding-left: 1.5rem;
            margin-top: 0.5rem;
        }

        .faq-answer li {
            margin-bottom: 0.3rem;
        }

        /* Chatbot Section */
        .chatbot-section {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-2xl);
            padding: 2rem;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-lg);
            display: flex;
            flex-direction: column;
            height: 500px;
        }

        .chatbot-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--gray-200);
        }

        .chatbot-avatar {
            width: 50px;
            height: 50px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            animation: pulse 2s infinite;
        }

        .chatbot-title {
            flex: 1;
        }

        .chatbot-title h3 {
            color: var(--primary);
            margin-bottom: 0.2rem;
        }

        .chatbot-title p {
            color: var(--gray-500);
            font-size: 0.8rem;
        }

        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            background: rgba(255, 255, 255, 0.5);
            border-radius: var(--border-radius-lg);
            margin-bottom: 1rem;
        }

        .chat-messages::-webkit-scrollbar {
            width: 6px;
        }

        .chat-messages::-webkit-scrollbar-track {
            background: var(--gray-200);
            border-radius: var(--border-radius-full);
        }

        .chat-messages::-webkit-scrollbar-thumb {
            background: var(--gradient-primary);
            border-radius: var(--border-radius-full);
        }

        .message {
            display: flex;
            gap: 0.8rem;
            animation: slideIn 0.3s ease;
        }

        .message.bot {
            align-self: flex-start;
        }

        .message.user {
            align-self: flex-end;
            flex-direction: row-reverse;
        }

        .message-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .message.bot .message-avatar {
            background: var(--gradient-primary);
            color: white;
        }

        .message.user .message-avatar {
            background: var(--gradient-accent);
            color: white;
        }

        .message-content {
            max-width: 70%;
            padding: 0.8rem 1.2rem;
            border-radius: var(--border-radius-lg);
            position: relative;
        }

        .message.bot .message-content {
            background: white;
            border: 1px solid var(--gray-200);
            border-top-left-radius: 0;
        }

        .message.user .message-content {
            background: var(--gradient-primary);
            color: white;
            border-top-right-radius: 0;
        }

        .message-time {
            font-size: 0.6rem;
            color: var(--gray-500);
            margin-top: 0.3rem;
            text-align: right;
        }

        .message.user .message-time {
            color: rgba(255, 255, 255, 0.7);
        }

        .chat-input-container {
            display: flex;
            gap: 0.5rem;
            background: var(--glass);
            backdrop-filter: var(--blur);
            border: 1px solid var(--glass-border);
            border-radius: var(--border-radius-full);
            padding: 0.5rem;
        }

        .chat-input {
            flex: 1;
            border: none;
            padding: 0.8rem 1.2rem;
            background: transparent;
            font-size: 0.95rem;
            color: var(--gray-800);
        }

        .chat-input:focus {
            outline: none;
        }

        .chat-input::placeholder {
            color: var(--gray-400);
        }

        .chat-send-btn {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: var(--gradient-primary);
            color: white;
            border: none;
            cursor: pointer;
            transition: var(--transition-bounce);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .chat-send-btn:hover {
            transform: scale(1.1);
            box-shadow: var(--shadow-lg);
        }

        .suggestions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-top: 0.5rem;
        }

        .suggestion-chip {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border: 1px solid var(--glass-border);
            padding: 0.4rem 1rem;
            border-radius: var(--border-radius-full);
            font-size: 0.8rem;
            color: var(--gray-600);
            cursor: pointer;
            transition: var(--transition-normal);
        }

        .suggestion-chip:hover {
            background: var(--gradient-primary);
            color: white;
            border-color: transparent;
            transform: translateY(-2px);
        }

        /* ===== MESSAGES ===== */
        .message {
            padding: 1rem 1.5rem;
            border-radius: var(--border-radius-lg);
            margin-bottom: 2rem;
            text-align: center;
            font-weight: 500;
            backdrop-filter: var(--blur);
            animation: slideIn 0.3s ease;
            border-left: 4px solid;
        }

        .message.success {
            background: rgba(16, 185, 129, 0.1);
            border-left-color: var(--secondary);
            color: var(--secondary-dark);
        }

        .message.error {
            background: rgba(239, 68, 68, 0.1);
            border-left-color: var(--danger);
            color: var(--danger);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* ===== FORM ===== */
        .form-container {
            max-width: 500px;
            margin: 0 auto;
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-2xl);
            padding: 2rem;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-lg);
        }

        .form-container h3 {
            font-size: 1.8rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--gray-700);
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            background: var(--glass);
            backdrop-filter: var(--blur);
            border: 2px solid var(--gray-200);
            border-radius: var(--border-radius-lg);
            font-size: 1rem;
            transition: var(--transition-bounce);
            color: var(--gray-800);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.1);
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236B7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1.2rem;
        }

        .info-box {
            background: rgba(124, 58, 237, 0.05);
            border-radius: var(--border-radius-lg);
            padding: 1.5rem;
            margin-top: 1.5rem;
            border-left: 4px solid var(--primary);
        }

        .info-box h4 {
            color: var(--primary);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-box p {
            color: var(--gray-600);
            font-size: 0.95rem;
            line-height: 1.7;
        }

        /* ===== CONTACT GRID ===== */
        .contact-section {
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-2xl);
            padding: 2rem;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-lg);
            margin-top: 2rem;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 1.5rem;
            background: var(--glass);
            backdrop-filter: var(--blur);
            border-radius: var(--border-radius-lg);
            border: 1px solid var(--glass-border);
            transition: var(--transition-bounce);
        }

        .contact-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary);
        }

        .contact-icon {
            width: 50px;
            height: 50px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            box-shadow: var(--shadow-md);
        }

        .contact-details h4 {
            color: var(--primary);
            margin-bottom: 0.3rem;
            font-size: 1rem;
        }

        .contact-details p {
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        .contact-details small {
            color: var(--gray-400);
            font-size: 0.7rem;
        }

        /* ===== RIPPLE EFFECT ===== */
        .btn .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            transform: scale(0);
            animation: ripple 0.6s linear;
        }

        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        /* ===== FOOTER ===== */
        .footer {
            background: var(--gray-900);
            color: white;
            padding: 4rem 2rem 2rem;
            margin-top: 4rem;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 3rem;
        }

        .footer-column h3 {
            color: var(--gray-300);
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: var(--gray-500);
            text-decoration: none;
            transition: var(--transition-normal);
        }

        .footer-links a:hover {
            color: white;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid var(--gray-800);
            color: var(--gray-500);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                align-items: stretch;
            }

            .nav-links {
                flex-direction: column;
                width: 100%;
            }

            .user-menu {
                flex-direction: column;
                width: 100%;
            }

            .lang-switcher {
                margin-left: 0;
                padding-left: 0;
                border-left: none;
                justify-content: center;
            }

            .chatbot-section {
                height: 450px;
            }

            .message-content {
                max-width: 85%;
            }
        }
    </style>
</head>
<body>
    <!-- Background Animé -->
    <div class="bg-animation">
        <div class="bg-gradient"></div>
        <div class="bg-circle"></div>
        <div class="bg-circle"></div>
    </div>

    <!-- Header 2026 -->
    <header class="header">
        <nav class="nav-container">
            <div class="logo">
                <div class="logo-icon">M</div>
                <span class="logo-text"><?php echo __('logo_text'); ?></span>
            </div>
            
            <div class="nav-links">
                <a href="<?php echo add_lang_param('index.php'); ?>" class="nav-link"><?php echo __('nav_accueil'); ?></a>
                <a href="<?php echo add_lang_param('service.php'); ?>" class="nav-link"><?php echo __('nav_services'); ?></a>
                <a href="<?php echo add_lang_param('help.php'); ?>" class="nav-link active"><?php echo __('nav_aide'); ?></a>
                
                <?php if ($utilisateur_connecte): ?>
                    <div class="user-menu">
                        <span class="user-greeting">
                            <?php printf(__('greeting'), htmlspecialchars($utilisateur_nom)); ?>
                        </span>
                        <a href="<?php echo add_lang_param('profil_patient.php'); ?>" class="btn btn-secondary"><?php echo __('btn_profil'); ?></a>
                        <a href="<?php echo add_lang_param('?deconnexion=1'); ?>" class="btn btn-danger"><?php echo __('btn_deconnexion'); ?></a>
                    </div>
                <?php elseif ($centre_connecte): ?>
                    <div class="user-menu">
                        <span class="user-greeting">
                            <?php printf(__('greeting_center'), htmlspecialchars($centre_nom)); ?>
                        </span>
                        <a href="<?php echo add_lang_param('centre_sante.php'); ?>" class="btn btn-secondary"><?php echo __('btn_mon_espace'); ?></a>
                        <a href="<?php echo add_lang_param('?deconnexion=1'); ?>" class="btn btn-danger"><?php echo __('btn_deconnexion'); ?></a>
                    </div>
                <?php elseif ($admin_connecte): ?>
                    <div class="user-menu">
                        <span class="user-greeting">
                            <?php echo __('greeting_admin'); ?>
                        </span>
                        <a href="<?php echo add_lang_param('service_admin.php'); ?>" class="btn btn-secondary"><?php echo __('btn_administration'); ?></a>
                        <a href="<?php echo add_lang_param('?deconnexion=1'); ?>" class="btn btn-danger"><?php echo __('btn_deconnexion'); ?></a>
                    </div>
                <?php else: ?>
                    <div class="user-menu">
                        <a href="<?php echo add_lang_param('connexion_patient.php'); ?>" class="btn btn-secondary"><?php echo __('btn_connexion'); ?></a>
                        <a href="<?php echo add_lang_param('service.php#compte'); ?>" class="btn btn-primary"><?php echo __('btn_inscription'); ?></a>
                    </div>
                <?php endif; ?>
                
                <!-- Sélecteur de langue -->
                <div class="lang-switcher">
                    <a href="?lang=fr" class="lang-link <?php echo $langue === 'fr' ? 'active' : ''; ?>">FR</a>
                    <a href="?lang=en" class="lang-link <?php echo $langue === 'en' ? 'active' : ''; ?>">EN</a>
                    <a href="?lang=ru" class="lang-link <?php echo $langue === 'ru' ? 'active' : ''; ?>">RU</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="main-content">
        <div class="page-header">
            <div class="header-badge"><?php echo __('header_badge'); ?></div>
            <h1><?php echo __('page_title_h1'); ?></h1>
            <p><?php echo __('page_subtitle'); ?></p>
        </div>
        
        <?php if (!empty($message_reset)): ?>
            <div class="message <?php echo $message_type_reset; ?>">
                <?php echo $message_reset; ?>
            </div>
        <?php endif; ?>
        
        <!-- Chatbot et FAQ -->
        <div class="chat-container">
            <!-- FAQ Section (à gauche) -->
            <div class="faq-section">
                <h2 class="section-title">
                    <span>❓</span> <?php echo __('faq_title'); ?>
                </h2>
                
                <div class="faq-item active">
                    <div class="faq-question">
                        <span><?php echo __('faq_q1'); ?></span>
                        <span class="icon">▼</span>
                    </div>
                    <div class="faq-answer">
                        <?php echo __('faq_a1'); ?>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span><?php echo __('faq_q2'); ?></span>
                        <span class="icon">▼</span>
                    </div>
                    <div class="faq-answer">
                        <?php echo __('faq_a2'); ?>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span><?php echo __('faq_q3'); ?></span>
                        <span class="icon">▼</span>
                    </div>
                    <div class="faq-answer">
                        <?php echo __('faq_a3'); ?>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span><?php echo __('faq_q4'); ?></span>
                        <span class="icon">▼</span>
                    </div>
                    <div class="faq-answer">
                        <?php echo __('faq_a4'); ?>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span><?php echo __('faq_q5'); ?></span>
                        <span class="icon">▼</span>
                    </div>
                    <div class="faq-answer">
                        <?php echo __('faq_a5'); ?>
                    </div>
                </div>
            </div>
            
            <!-- Chatbot Section (à droite) -->
            <div class="chatbot-section">
                <div class="chatbot-header">
                    <div class="chatbot-avatar">🤖</div>
                    <div class="chatbot-title">
                        <h3><?php echo __('chatbot_title'); ?></h3>
                        <p><?php echo __('chatbot_subtitle'); ?></p>
                    </div>
                </div>
                
                <div class="chat-messages" id="chatMessages">
                    <!-- Message d'accueil du bot -->
                    <div class="message bot">
                        <div class="message-avatar">🤖</div>
                        <div class="message-content">
                            <?php echo __('chatbot_welcome'); ?>
                            <div class="message-time"><?php echo date('H:i'); ?></div>
                        </div>
                    </div>
                </div>
                
                <div class="suggestions" id="suggestions">
                    <span class="suggestion-chip" onclick="sendSuggestion('<?php echo addslashes(__('suggestion_rdv')); ?>')"><?php echo __('suggestion_rdv'); ?></span>
                    <span class="suggestion-chip" onclick="sendSuggestion('<?php echo addslashes(__('suggestion_centre')); ?>')"><?php echo __('suggestion_centre'); ?></span>
                    <span class="suggestion-chip" onclick="sendSuggestion('<?php echo addslashes(__('suggestion_password')); ?>')"><?php echo __('suggestion_password'); ?></span>
                    <span class="suggestion-chip" onclick="sendSuggestion('<?php echo addslashes(__('suggestion_avis')); ?>')"><?php echo __('suggestion_avis'); ?></span>
                </div>
                
                <div class="chat-input-container">
                    <input type="text" class="chat-input" id="chatInput" placeholder="<?php echo __('chatbot_placeholder'); ?>" onkeypress="handleKeyPress(event)">
                    <button class="chat-send-btn" onclick="sendMessage()">
                        <span>➤</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Formulaire de réinitialisation de mot de passe -->
        <div class="form-container" style="margin-top: 2rem;">
            <h3><?php echo __('reset_title'); ?></h3>
            
            <form method="POST" action="<?php echo add_lang_param(htmlspecialchars($_SERVER["PHP_SELF"])); ?>">
                <input type="hidden" name="demande_reset" value="1">
                
                <div class="form-group">
                    <label><?php echo __('account_type'); ?></label>
                    <select name="type_compte" class="form-control" required>
                        <option value=""><?php echo __('select_type'); ?></option>
                        <option value="patient"><?php echo __('patient_option'); ?></option>
                        <option value="centre"><?php echo __('centre_option'); ?></option>
                        <option value="admin"><?php echo __('admin_option'); ?></option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label><?php echo __('email_label'); ?></label>
                    <input type="email" name="email" class="form-control" placeholder="<?php echo __('email_placeholder'); ?>" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <span>🔑</span> <?php echo __('send_link'); ?>
                </button>
            </form>
        </div>

        <!-- Contact Section -->
        <div class="contact-section">
            <h2 class="section-title">
                <span>📞</span> <?php echo __('contact_title'); ?>
            </h2>
            
            <div class="contact-grid">
                <div class="contact-item">
                    <div class="contact-icon">✉️</div>
                    <div class="contact-details">
                        <h4><?php echo __('contact_email_title'); ?></h4>
                        <p><?php echo __('contact_email'); ?></p>
                        <small><?php echo __('contact_email_hours'); ?></small>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">📞</div>
                    <div class="contact-details">
                        <h4><?php echo __('contact_phone_title'); ?></h4>
                        <p><?php echo __('contact_phone'); ?></p>
                        <small><?php echo __('contact_phone_hours'); ?></small>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">💬</div>
                    <div class="contact-details">
                        <h4><?php echo __('contact_chat_title'); ?></h4>
                        <p><?php echo __('contact_chat'); ?></p>
                        <small><?php echo __('contact_chat_desc'); ?></small>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">📍</div>
                    <div class="contact-details">
                        <h4><?php echo __('contact_address_title'); ?></h4>
                        <p><?php echo __('contact_address'); ?></p>
                        <small><?php echo __('contact_address_city'); ?></small>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-column">
                <h3><?php echo __('footer_medeval'); ?></h3>
                <ul class="footer-links">
                    <li><a href="<?php echo add_lang_param('index.php'); ?>"><?php echo __('footer_accueil'); ?></a></li>
                    <li><a href="#"><?php echo __('footer_a_propos'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('service.php'); ?>"><?php echo __('footer_services'); ?></a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3><?php echo __('footer_compte'); ?></h3>
                <ul class="footer-links">
                    <li><a href="<?php echo add_lang_param('connexion_patient.php'); ?>"><?php echo __('footer_connexion_patient'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('con_sante.php'); ?>"><?php echo __('footer_connexion_centre'); ?></a></li>
                    <li><a href="<?php echo add_lang_param('admin_con.php'); ?>"><?php echo __('footer_connexion_admin'); ?></a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3><?php echo __('footer_aide'); ?></h3>
                <ul class="footer-links">
                    <li><a href="<?php echo add_lang_param('help.php'); ?>"><?php echo __('footer_centre_aide'); ?></a></li>
                    <li><a href="#"><?php echo __('footer_faq'); ?></a></li>
                    <li><a href="#"><?php echo __('footer_contact'); ?></a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p><?php echo __('footer_copyright'); ?></p>
        </div>
    </footer>

    <script>
        // Gestion des FAQ
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const faqItem = question.parentElement;
                faqItem.classList.toggle('active');
            });
        });

        // Chatbot
        const chatMessages = document.getElementById('chatMessages');
        const chatInput = document.getElementById('chatInput');

        // Base de connaissances du chatbot (traduite dynamiquement)
        const knowledgeBase = {
            <?php
            $kb_keys = [
                'prendre rendez-vous' => 'kb_rdv',
                'comment prendre un rendez-vous' => 'kb_rdv',
                'rdv' => 'kb_rdv',
                'créer un compte centre' => 'kb_inscription_centre',
                'inscription centre' => 'kb_inscription_centre',
                'mot de passe oublié' => 'kb_mdp_oublie',
                'oublie mot de passe' => 'kb_mdp_oublie',
                'donner avis' => 'kb_donner_avis',
                'comment donner un avis' => 'kb_donner_avis',
                'annuler rendez-vous' => 'kb_annuler_rdv',
                'comment annuler' => 'kb_annuler_rdv',
                'modifier profil' => 'kb_modifier_profil',
                'code confirmation' => 'kb_code_confirmation',
                'bonjour' => 'kb_bonjour',
                'merci' => 'kb_merci',
                'aide' => 'kb_aide',
            ];
            foreach ($kb_keys as $key => $trans_key) {
                echo "'" . addslashes($key) . "': '" . addslashes(str_replace("\n", "\\n", __($trans_key))) . "',\n";
            }
            ?>
        };

        function sendMessage() {
            const message = chatInput.value.trim();
            if (message === '') return;
            
            // Ajouter le message de l'utilisateur
            addMessage(message, 'user');
            chatInput.value = '';
            
            // Répondre après un court délai
            setTimeout(() => {
                const response = getBotResponse(message);
                addMessage(response, 'bot');
            }, 500);
        }

        function sendSuggestion(suggestion) {
            chatInput.value = suggestion;
            sendMessage();
        }

        function addMessage(text, sender) {
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${sender}`;
            
            const avatar = document.createElement('div');
            avatar.className = 'message-avatar';
            avatar.textContent = sender === 'bot' ? '🤖' : '👤';
            
            const content = document.createElement('div');
            content.className = 'message-content';
            
            // Remplacer les retours à la ligne par des <br>
            content.innerHTML = text.replace(/\n/g, '<br>');
            
            const time = document.createElement('div');
            time.className = 'message-time';
            time.textContent = new Date().toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
            
            content.appendChild(time);
            
            messageDiv.appendChild(avatar);
            messageDiv.appendChild(content);
            
            chatMessages.appendChild(messageDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        function getBotResponse(userMessage) {
            userMessage = userMessage.toLowerCase();
            
            // Recherche dans la base de connaissances
            for (const [key, response] of Object.entries(knowledgeBase)) {
                if (userMessage.includes(key)) {
                    return response;
                }
            }
            
            // Réponse par défaut
            return "<?php echo addslashes(__('kb_default')); ?>";
        }

        function handleKeyPress(event) {
            if (event.key === 'Enter') {
                sendMessage();
            }
        }

        // Effet de ripple sur les boutons
        const buttons = document.querySelectorAll('.btn');
        buttons.forEach(button => {
            button.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                ripple.className = 'ripple';
                const rect = button.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = e.clientX - rect.left - size/2 + 'px';
                ripple.style.top = e.clientY - rect.top - size/2 + 'px';
                ripple.style.position = 'absolute';
                ripple.style.borderRadius = '50%';
                ripple.style.backgroundColor = 'rgba(255, 255, 255, 0.6)';
                ripple.style.transform = 'scale(0)';
                ripple.style.animation = 'ripple 0.6s linear';
                
                const existingRipple = button.querySelector('.ripple');
                if (existingRipple) existingRipple.remove();
                
                button.style.position = 'relative';
                button.appendChild(ripple);
                
                setTimeout(() => ripple.remove(), 600);
            });
        });

        // Animation d'entrée
        document.addEventListener('DOMContentLoaded', function() {
            const mainContent = document.querySelector('.main-content');
            mainContent.style.opacity = '0';
            setTimeout(() => {
                mainContent.style.transition = 'all 0.5s ease';
                mainContent.style.opacity = '1';
            }, 100);
        });
    </script>
</body>
</html>