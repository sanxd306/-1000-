วิธีใช้
1. แตก ZIP แล้วใน Dreamweaver เลือก Site > New Site ชี้ไปที่โฟลเดอร์ album
2. เปิด config.php เปลี่ยนรหัสเชิญจาก change-me
3. อัปโหลดทุกไฟล์ (รวม .htaccess, data, uploads) ขึ้นโฮสต์ PHP 7.4 ขึ้นไป ที่เปิด pdo_sqlite และ zip (แนะนำ Apache และ HTTPS)
4. ให้โฟลเดอร์ data และ uploads เขียนไฟล์ได้
5. ทดสอบว่าเปิด yoursite/data/album.sqlite แล้วต้องถูกปฏิเสธ (หลังสมัครคนแรก)
6. ถ้าอัปโหลดรูปใหญ่ไม่ได้ เพิ่ม upload_max_filesize และ post_max_size ในแผงโฮสต์
หมายเหตุ: ดูแบบ Live View ของ Dreamweaver ต้องตั้งค่าเซิร์ฟเวอร์ทดสอบ PHP ก่อน
