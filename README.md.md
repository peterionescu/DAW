# README - Gestionarea activitatii unei facultati

## Descriere pe scurt
Aplicatie web simpla pentru gestionarea activitatii unei facultati: studenti, profesori, discipline, inscrieri si note. Utilizatorii au acces in functie de rol (admin, profesor, student).

## Functionalitati principale
- Autentificare cu roluri (admin / profesor / student)
- CRUD pentru studenti, profesori, discipline (admin)
- Inscrieri studenti la discipline (admin)
- Note: admin si profesor pot adauga/edita/sterge, studentul doar vede
- Import Excel studenti (.xlsx)
- Export Excel studenti (.xls)
- Statistici note (grafic pe intervale 1-4, 5-7, 8-10)
- reCAPTCHA pe login si inregistrare

## Roluri
- **Admin**: gestionare completa (studenti, profesori, discipline, inscrieri, note)
- **Profesor**: vede studenti/profesori/discipline, note doar la disciplinele lui
- **Student**: vede doar disciplinele si notele proprii

## Baza de date (sumar)
Tabele:
- `users`: id, username, password, rol
- `studenti`: id, user_id (optional), nume, prenume, grupa, an_studiu
- `profesori`: id, user_id (optional), nume, prenume, departament
- `discipline`: id, nume, semestru, credite, an, profesor_id
- `inscrieri`: id, student_id, disciplina_id
- `note`: id, student_id, disciplina_id, valoare, data_nota

Relatii:
- student/profesor poate avea cont (user_id)
- studenti si discipline sunt legate prin `inscrieri`
- notele sunt legate de student + disciplina

## Instalare si rulare (momental local, unrmeaza fostarea)
1. Porneste Apache si MySQL din XAMPP.
2. Importa `schema.sql` in phpMyAdmin.
3. Acceseaza proiectul la `http://localhost/DAW/`.
4. Creeaza conturi student/profesor din `register.php`.

## Observatii
- Contul de admin trebuie creat o singura data in tabelul `users`.
- Pentru un cont de profesor/student, se introduce ID-ul din tabela corespunzatoare.
