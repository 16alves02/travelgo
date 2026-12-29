-- TravelGo! - dados iniciais de demonstração
-- Importar depois do schema: mysql -u root -p travelgo < database/seed.sql
-- Contas de demonstração: admin@travelgo.pt / admin123 e cliente@travelgo.pt / cliente123

SET NAMES utf8mb4;
USE travelgo;

INSERT INTO users (name, email, phone, password_hash, role) VALUES
    ('Administrador TravelGo', 'admin@travelgo.pt', '910000000', '$2y$10$eKYSmwS85QMcYJb/blNZVupHjXqhDFM3ytqVVqjlxY/hLyNwDbANy', 'admin'),
    ('Cliente Demonstração', 'cliente@travelgo.pt', '920000000', '$2y$10$9DPZdEFh76l0wyIzBUFpse9vQFe5qhY5aCYeg.meRP77Ib0CVNpAy', 'utilizador')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO packages (title, destination, country, price, duration_days, description, image_url) VALUES
    ('Porto e Douro sem pressas', 'Porto', 'Portugal', 349.00, 4,
     'Quatro dias entre a Ribeira do Porto, as caves de Vila Nova de Gaia e um cruzeiro no Douro, com alojamento central e pequeno-almoço incluído.',
     'assets/img/porto.jpg'),
    ('Santorini ao pôr do sol', 'Santorini', 'Grécia', 899.00, 5,
     'Casas brancas, cúpulas azuis e o pôr do sol de Oia. Inclui voo, hotel com vista para a caldeira e passeio de barco às ilhas vulcânicas.',
     'assets/img/santorini.jpg'),
    ('Paris clássico', 'Paris', 'França', 649.00, 4,
     'Torre Eiffel, Montmartre e um cruzeiro no Sena ao fim do dia. Hotel junto ao metro e entradas prioritárias nos museus principais.',
     'assets/img/paris.jpg'),
    ('Bali entre templos e arrozais', 'Ubud', 'Indonésia', 1299.00, 9,
     'Nove dias entre templos, arrozais em socalcos e praias de areia clara, com guia local e tempo livre para descansar.',
     'assets/img/bali.jpg'),
    ('Quioto e os templos antigos', 'Quioto', 'Japão', 1499.00, 8,
     'Bambuzais de Arashiyama, o pavilhão dourado e as ruas de Gion ao entardecer, com passe de comboio incluído.',
     'assets/img/quioto.jpg'),
    ('Islândia, terra de fogo e gelo', 'Reiquiavique', 'Islândia', 1199.00, 6,
     'Cascatas, praias de areia negra e a lagoa glaciar de Jökulsárlón, com caça às auroras boreais nas noites limpas.',
     'assets/img/islandia.jpg'),
    ('Maldivas em modo descanso', 'Atol de Malé', 'Maldivas', 1899.00, 7,
     'Uma semana numa ilha de águas turquesa, com snorkeling nos recifes e jantar na praia incluídos.',
     'assets/img/maldivas.jpg'),
    ('Costa Amalfitana de carro', 'Positano', 'Itália', 999.00, 6,
     'Positano, Amalfi e Ravello pela estrada mais bonita de Itália, com paragens para limoncello e banhos de mar.',
     'assets/img/amalfi.jpg');

INSERT INTO reviews (name, rating, comment) VALUES
    ('Mariana S.', 5, 'Reservei Santorini em cinco minutos e correu tudo como descrito. O pôr do sol em Oia vale cada euro.'),
    ('Tiago R.', 5, 'O pacote do Porto e Douro foi perfeito para um fim de semana prolongado. Hotel central e tudo organizado.'),
    ('Inês C.', 4, 'A viagem à Islândia foi incrível. Só faltou mais um dia para a lagoa glaciar, mas recomendo na mesma.');
