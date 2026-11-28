INSERT INTO categories (name) VALUES
('Цветочные'),
('Древесные'),
('Восточные'),
('Уход за лицом'),
('Макияж'),
('Уход за телом');

INSERT INTO products (category_id, name, brand, price, volume, description, image, stock) VALUES
(1, 'Good Girl Gone Bad', 'Kilian', 45500, '50 мл', 'Искушение в цветах иланг-иланга и жасмина.', 'p1.png', 12),
(3, 'Lost Cherry', 'Tom Ford', 52000, '50 мл', 'Греховная вишня, роза и чувственная пачуля.', 'p2.png', 8),
(3, 'Baccarat Rouge 540', 'Francis Kurkdjian', 65000, '70 мл', 'Драгоценное сияние шафрана и амбры.', 'p3.png', 5),
(1, 'Kirke', 'Tiziana Terenzi', 42500, '100 мл', 'Сочный персик и тропические цветы, пьянящий коктейль.', 'p4.png', 10),
(1, 'Narciso Poudrée', 'Narciso Rodriguez', 10500, '50 мл', 'Нежный мускус в облаке цветочной пудры.', 'p5.png', 20),
(2, 'Replica Jazz Club', 'Maison Martin Margiela', 14900, '100 мл', 'Табачный ром, кожа и атмосфера джаз-бара.', 'p6.png', 15),
(2, 'Gypsy Water', 'Byredo', 18500, '50 мл', 'Свобода соснового леса, костра и ванили.', 'p7.png', 9),
(2, 'Cocaine', 'Franck Boclet', 15000, '100 мл', 'Ледяной перец, мята и эвкалипт, острый холодок.', 'p8.png', 7),
(3, 'Lady Vengeance', 'Juliette Has A Gun', 14500, '75 мл', 'Роскошная роза на бархате пачули и ванили.', 'p9.png', 14),
(2, 'Santal', 'Headspace', 9800, '50 мл', 'Чистый, медитативный сандал и уютная древесина.', 'p10.png', 18),
(4, 'Moisture Surge', 'Clinique', 3900, '50 мл', 'Увлажняющий гель-крем для лица на каждый день.', NULL, 25),
(4, 'Advanced Night Repair', 'Estée Lauder', 8900, '30 мл', 'Ночная сыворотка для восстановления кожи лица.', NULL, 11),
(4, 'Sensibio H2O', 'Bioderma', 1400, '250 мл', 'Мицеллярная вода для снятия макияжа и очищения кожи.', NULL, 40),
(5, 'Rouge Pur Couture', 'Yves Saint Laurent', 4200, '3 г', 'Насыщенная помада с атласным финишем.', NULL, 16),
(5, 'Better Than Sex', 'Too Faced', 3400, '8 мл', 'Тушь для объёма и выразительности ресниц.', NULL, 22),
(5, 'Teint Idole Ultra Wear', 'Lancôme', 5300, '30 мл', 'Стойкий тональный крем с ровным покрытием.', NULL, 13),
(6, 'Huile Prodigieuse', 'Nuxe', 2600, '100 мл', 'Сухое масло для лица, тела и волос.', NULL, 19),
(6, 'Resurrection Hand Balm', 'Aesop', 3600, '75 мл', 'Питательный бальзам для рук с цитрусовым ароматом.', NULL, 17);
