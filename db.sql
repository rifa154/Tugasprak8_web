CREATE TABLE novels (
    id SERIAL PRIMARY KEY,
    judul VARCHAR(255),
    penulis VARCHAR(255),
    genre VARCHAR(100),
    deskripsi TEXT,
    cover VARCHAR(255)
);

INSERT INTO novels (judul, penulis, genre, deskripsi, cover) VALUES
('Badboy Tampan dan Gadis Mafia', 'Queenciicii', 'Fiksi', 'Farah Anindita Bagaskara pewaris mafia cantik dan kejam. Attar Lukman Jhonson pria tampan dan kejam.', 'novel1.jpg'),
('Pada Akhirnya Aku Pergi', 'j_12iar', 'Balas dendam', 'maaf tuhan aku sudah lelah.', 'novel2.jpg'),
('The Immortal Brothers', 'irael', 'Balas dendam', 'Cerita ini merupakan kumpulan beberapa makhluk mitologi.', 'novel3.jpg');
