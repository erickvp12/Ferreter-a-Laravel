# ProyectoFerreteriaLaravel
 


Antes de ejecutar, primeramente realizar composer update, luego php artisan key:generate,
en el archivo .env en la parte del mail colocar:

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=micorreo@gmail.com
MAIL_PASSWORD=clave
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=null
MAIL_FROM_NAME="${APP_NAME}"

NO recuerdo bien si en el controlador MailsController el atributo from es solo
a nivel de vista que afecta, o acaso habrá un error si ese correo no concuerda con el del
archivo .env# Ferreter-a-Laravel
