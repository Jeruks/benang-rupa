@echo off
title Benang Rupa - Cloudflare Online Tunnel
color 0A
cls
echo ================================================================
echo           BENANG RUPA - CLOUDFLARE ONLINE TUNNEL
echo ================================================================
echo.
echo  [1] Pastikan Apache dan MySQL di Laragon sudah nyala (Start All).
echo  [2] Sedang menghubungkan laptop kamu ke jaringan Cloudflare...
echo.
echo  Perhatikan link berakhiran .trycloudflare.com di bawah ini.
echo  Link itulah yang kamu copy dan kirim ke Dosen / buka di HP kamu!
echo.
echo  Contoh cara buka di browser:
echo  https://xxxx-xxxx.trycloudflare.com/benang-rupa/
echo.
echo  (Tekan Ctrl + C pada jendela ini jika ingin mematikan link online)
echo ================================================================
echo.

D:\laragon\bin\cloudflared.exe tunnel --url http://localhost:80

pause

