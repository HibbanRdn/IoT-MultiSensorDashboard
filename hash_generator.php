<?php
echo password_hash("admin123", PASSWORD_BCRYPT); // untuk admin
echo "\n";
echo password_hash("dosen123", PASSWORD_BCRYPT); // untuk dosen
echo "\n";
echo password_hash("mhs123", PASSWORD_BCRYPT); // untuk mahasiswa
