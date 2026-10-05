USE praktikum_web_2401020147;

-- 2 program studi
INSERT INTO program_studi (nama_prodi) VALUES
    ('Teknik Informatika'),
    ('Sistem Informasi');

-- 4 mahasiswa
INSERT INTO mahasiswa
    (nim, nama, email, usia, program_studi_id)
VALUES
    ('2401020147', 'Misye Khalina Aprilia Marbun', 'misye@example.com', 20, 1),
    ('2401020148', 'Andi Saputra', 'andi@example.com', 21, 1),
    ('2401020149', 'Siti Rahma', 'siti@example.com', 19, 2),
    ('2401020150', 'Budi Pratama', 'budi@example.com', 22, 2);

-- UPDATE satu data
UPDATE mahasiswa
SET email = 'misye.baru@example.com'
WHERE nim = '2401020147';

-- DELETE data sementara
DELETE FROM mahasiswa
WHERE nim = '2401020150';

-- SELECT JOIN (hasil akhir 3 mahasiswa)
SELECT m.nim, m.nama, m.email, m.usia, p.nama_prodi
FROM mahasiswa AS m
JOIN program_studi AS p
    ON p.id = m.program_studi_id
ORDER BY m.nim;