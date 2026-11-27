INSERT INTO categories (name) VALUES
('Цветочные'),
('Древесные'),
('Восточные');

INSERT INTO products (category_id, name, brand, price, volume, description, image, stock) VALUES
('Цветочные'),
('Древесные'),
('Восточные'),
('Уход за лицом'),
('Макияж'),
('Уход за телом');
(1, 'Good Girl Gone Bad', 'Kilian', 45500, '50 мл', 'Искушение в цветах иланг-иланга и жасмина.', 'p1.png', 12),
(3, 'Lost Cherry', 'Tom Ford', 52000, '50 мл', 'Греховная вишня, роза и чувственная пачуля.', 'p2.png', 8),
(3, 'Baccarat Rouge 540', 'Francis Kurkdjian', 65000, '70 мл', 'Драгоценное сияние шафрана и амбры.', 'p3.png', 5),
(1, 'Kirke', 'Tiziana Terenzi', 42500, '100 мл', 'Сочный персик и тропические цветы, пьянящий коктейль.', 'p4.png', 10);
