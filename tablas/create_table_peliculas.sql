CREATE TABLE peliculas(
	id INT AUTO_INCREMENT PRIMARY KEY,
	titulo VARCHAR(255) NOT NULL,
	director VARCHAR(255) NOT NULL,
	fecha_estreno DATE NOT NULL,
	genero VARCHAR(100) NOT NULL,
	disponible INT NOT NULL,
	usuario_alta VARCHAR(255),
	fecha_alta DATETIME,
	ip_alta CHAR(15),
	usuario_modi VARCHAR(255),
	fecha_modi DATETIME,
	ip_modi CHAR(15)
);




INSERT INTO peliculas(titulo, director, fecha_estreno, genero, disponible) VALUES
('Pelicula0', 'Curbelo', '1995-04-12' , 'Terror','1'),
('Pelicula1', 'García','1995-04-12'   , 'Amor'  ,'1'),
('Pelicula2', 'Fernández','1998-07-23', 'Humor' ,'0'),
('Pelicula3', 'Rodríguez','1992-11-05', 'Humor' ,'0'),
('Pelicula4', 'Pérez','2000-02-18'    , 'Humor' ,'0'),
('Pelicula5', 'Martínez', '1997-09-30', 'Terror','0'),
('Pelicula6', 'López','2001-06-14'    , 'Accion','0'),
('Pelicula7', 'Sánchez', '1994-12-03' , 'Accion','0'),
('Pelicula8', 'Gómez', '1999-03-27'   , 'Accion','1'),
('Pelicula9', 'Díaz', '1996-08-09'    , 'Terror','1'),
('Pelicula13', 'Alonso', '1991-07-08' ,'Comedia','0'),
('Pelicula10', 'Moreno', '2002-01-16' , 'Amor'  ,'0'),
('Pelicula12', 'Romero', '1998-10-11' , 'Terror','0'),
('Pelicula14', 'Pepe', '2000-04-25'   ,'Comedia','0'),
('Pelicula16', 'Torres', '1997-11-19' , 'Terror','0'),
('Pelicula17', 'Vázquez', '1990-06-06', 'Horror','1'),
('Pelicula19', 'Ortega', '1996-12-15' , 'Terror','1'),
('Pelicula15', 'Navarro', '1995-02-13','Comedia','1'),
('Pelicula11', 'Muñoz', '1993-05-21'  , 'Terror','0'),
('Pelicula18', 'Castro',  '2001-09-22', 'Horror','1'),
('Pelicula20', 'Ramos', '1999-08-31'  , 'Terror','1');