@echo off
set "root=rasa-nusantara"
mkdir %root%\admin\modules %root%\assets\css %root%\assets\img %root%\assets\uploads %root%\includes
echo. > %root%\index.php
echo. > %root%\menu.php
echo. > %root%\admin\index.php
echo. > %root%\admin\login.php
echo. > %root%\includes\db.php
echo. > %root%\includes\auth.php
echo Project structure for Rasa Nusantara created!
pause