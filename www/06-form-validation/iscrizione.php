<?php
declare(strict_types=1);

require_once __DIR__ . '/supporto.php';

const NOME_MAX_BYTE = 80;
const NOTE_MAX_BYTE = 500;
const LABORATORI = ['php' => 'PHP', 'reti' => 'Reti'];

function validaIscrizione(array $campi): array
{
    $errori = [];
    $nome = trim(testoRicevuto($campi, 'nome') ?? '');
    $email = trim(testoRicevuto($campi, 'email') ?? '');

    if ($nome === '') {
        $errori['nome'] = 'Inserisci il nome come testo.';
    } elseif (strlen($nome) > NOME_MAX_BYTE) {
        $errori['nome'] = 'Il nome può contenere al massimo ' . NOME_MAX_BYTE . ' byte.';
    }

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errori['email'] = 'Inserisci un indirizzo email valido.';
    }

    $eta = filter_var(testoRicevuto($campi, 'eta') ?? '', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 14, 'max_range' => 100],
    ]);
    if ($eta === false) {
        $errori['eta'] = 'Inserisci un’età intera fra 14 e 100.';
    }

    $accompagnatori = filter_var(testoRicevuto($campi, 'accompagnatori') ?? '', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0, 'max_range' => 3],
    ]);
    if ($accompagnatori === false) {
        $errori['accompagnatori'] = 'Inserisci un numero intero fra 0 e 3.';
    }

    $laboratorio = testoRicevuto($campi, 'laboratorio');
    if ($laboratorio === null || !array_key_exists($laboratorio, LABORATORI)) {
        $errori['laboratorio'] = 'Scegli un laboratorio tra quelli proposti.';
    }

    // Una chiave facoltativa può mancare. Se arriva, deve contenere testo.
    $note = array_key_exists('note', $campi) ? testoRicevuto($campi, 'note') : '';
    if ($note === null || strlen($note) > NOTE_MAX_BYTE) {
        $errori['note'] = 'Usa al massimo ' . NOTE_MAX_BYTE . ' byte di testo nelle note.';
    }

    if (testoRicevuto($campi, 'regole') !== 'si') {
        $errori['regole'] = 'Conferma di aver letto le regole del laboratorio.';
    }

    $dati = [];
    if ($errori === []) {
        $dati = [
            'Nome' => $nome,
            'Email' => $email,
            'Età' => $eta,
            'Accompagnatori' => $accompagnatori,
            'Laboratorio' => LABORATORI[$laboratorio],
            'Note' => $note === '' ? 'Nessuna' : $note,
        ];
    }

    return ['errori' => $errori, 'dati' => $dati];
}
