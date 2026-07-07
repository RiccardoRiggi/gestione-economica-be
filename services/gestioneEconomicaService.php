<?php

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: getCategorieBudgetMensileByContoCorrente
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('getCategorieBudgetMensileByContoCorrente')) {
    function getCategorieBudgetMensileByContoCorrente($idContoCorrente)
    {
        verificaValiditaToken();

        $sql = "SELECT nomeCategoria, descrizioneCategoria, coloreCategoria, iconaCategoria, isEsclusaDalTotale, nome, cognome, cbm.idContoCorrente, cbm.idCategoriaOperazione, cbm.idUtente, budget, cbm.dataCreazione FROM " . PREFISSO_TAVOLA . "_categorie_budget_mensile cbm, " . PREFISSO_TAVOLA . "_categorie_operazioni co," . PREFISSO_TAVOLA . "_utenti u WHERE u.idUtente = cbm.idUtente AND cbm.idCategoriaOperazione = co.idCategoriaOperazione AND cbm.idContoCorrente = :idContoCorrente AND cbm.dataEliminazione IS NULL AND u.dataEliminazione IS NULL";



        $conn = apriConnessione();
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':idContoCorrente', $idContoCorrente);
        $stmt->execute();
        $result = $stmt->fetchAll();
        chiudiConnessione($conn);

        $array = [];
        foreach ($result as $value) {
            $tmp = $value;
            $tmp["nome"] = decifraStringa($value["nome"]);
            $tmp["cognome"] = decifraStringa($value["cognome"]);
            array_push($array, $tmp);
        }

        return restituisciOggettoFiltrato(
            $array,
            array("idContoCorrente", "idCategoriaOperazione", "idUtente", "budget", "dataCreazione", "nome", "cognome", "nomeCategoria", "descrizioneCategoria", "coloreCategoria", "iconaCategoria", "isEsclusaDalTotale")
        );
    }
}

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: inserisciCategoriaBudgetMensile
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('inserisciCategoriaBudgetMensile')) {
    function inserisciCategoriaBudgetMensile($idContoCorrente, $idCategoriaOperazione, $idUtente, $budget)
    {
        verificaValiditaToken();

        $sql = "INSERT INTO " . PREFISSO_TAVOLA . "_categorie_budget_mensile (idContoCorrente, idCategoriaOperazione, idUtente, budget) VALUES (:idContoCorrente, :idCategoriaOperazione, :idUtente, :budget) ";



        $conn = apriConnessione();
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':idContoCorrente', $idContoCorrente);
        $stmt->bindParam(':idCategoriaOperazione', $idCategoriaOperazione);
        $stmt->bindParam(':idUtente', $idUtente);
        $stmt->bindParam(':budget', $budget);
        $stmt->execute();
        chiudiConnessione($conn);

        return true;
    }
}

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: modificaCategoriaBudgetMensile
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('modificaCategoriaBudgetMensile')) {
    function modificaCategoriaBudgetMensile($idContoCorrente, $idCategoriaOperazione, $idUtente, $budget)
    {
        verificaValiditaToken();

        $sql = "UPDATE " . PREFISSO_TAVOLA . "_categorie_budget_mensile SET budget = :budget WHERE idContoCorrente = :idContoCorrente AND idCategoriaOperazione = :idCategoriaOperazione AND idUtente = :idUtente AND dataEliminazione IS NULL";



        $conn = apriConnessione();
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':budget', $budget);
        $stmt->bindParam(':idContoCorrente', $idContoCorrente);
        $stmt->bindParam(':idCategoriaOperazione', $idCategoriaOperazione);
        $stmt->bindParam(':idUtente', $idUtente);
        $stmt->execute();

        $righeAggiornate = $stmt->rowCount();
        chiudiConnessione($conn);

        return $righeAggiornate > 0;
    }
}

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: eliminaCategoriaBudgetMensile
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('eliminaCategoriaBudgetMensile')) {
    function eliminaCategoriaBudgetMensile($idContoCorrente, $idCategoriaOperazione, $idUtente)
    {
        verificaValiditaToken();

        $sql = "UPDATE " . PREFISSO_TAVOLA . "_categorie_budget_mensile SET dataEliminazione = CURRENT_TIMESTAMP WHERE idContoCorrente = :idContoCorrente AND idCategoriaOperazione = :idCategoriaOperazione AND idUtente = :idUtente AND dataEliminazione IS NULL";



        $conn = apriConnessione();
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':idContoCorrente', $idContoCorrente);
        $stmt->bindParam(':idCategoriaOperazione', $idCategoriaOperazione);
        $stmt->bindParam(':idUtente', $idUtente);
        $stmt->execute();

        $righeAggiornate = $stmt->rowCount();
        chiudiConnessione($conn);

        return $righeAggiornate > 0;
    }
}

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: getCategoriaBudgetMensile
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('getCategoriaBudgetMensile')) {
    function getCategoriaBudgetMensile($idContoCorrente, $idCategoriaOperazione)
    {
        verificaValiditaToken();

        $sql = "SELECT nomeCategoria, descrizioneCategoria, coloreCategoria, iconaCategoria, isEsclusaDalTotale, nome, cognome, cbm.idContoCorrente, cbm.idCategoriaOperazione, cbm.idUtente, budget, cbm.dataCreazione FROM " . PREFISSO_TAVOLA . "_categorie_budget_mensile cbm, " . PREFISSO_TAVOLA . "_categorie_operazioni co, " . PREFISSO_TAVOLA . "_utenti u WHERE u.idUtente = cbm.idUtente AND cbm.idContoCorrente = :idContoCorrente  AND cbm.idCategoriaOperazione = co.idCategoriaOperazione AND cbm.idCategoriaOperazione = :idCategoriaOperazione AND cbm.dataEliminazione IS NULL AND u.dataEliminazione IS NULL";




        $conn = apriConnessione();
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':idContoCorrente', $idContoCorrente);
        $stmt->bindParam(':idCategoriaOperazione', $idCategoriaOperazione);
        $stmt->execute();

        $result = $stmt->fetchAll();
        chiudiConnessione($conn);

        $array = [];
        foreach ($result as $value) {
            $tmp = $value;
            $tmp["nome"] = decifraStringa($value["nome"]);
            $tmp["cognome"] = decifraStringa($value["cognome"]);
            array_push($array, $tmp);
        }

        return restituisciOggettoFiltrato(
            $array,
            array("idContoCorrente", "idCategoriaOperazione", "idUtente", "budget", "dataCreazione", "nome", "cognome", "nomeCategoria", "descrizioneCategoria", "coloreCategoria", "iconaCategoria", "isEsclusaDalTotale")
        );
    }
}

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: getListaContiCorrente
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('getListaContiCorrente')) {
    function getListaContiCorrente()
    {
        verificaValiditaToken();

        $sql = "SELECT 
                    idContoCorrente, nomeContoCorrente, descrizioneContoCorrente, dataCreazione, dataInizio, dataFine FROM " . PREFISSO_TAVOLA . "_conti_corrente WHERE dataEliminazione IS NULL ORDER BY dataCreazione DESC";



        $conn = apriConnessione();
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        $result = $stmt->fetchAll();
        chiudiConnessione($conn);

        return restituisciOggettoFiltrato(
            $result,
            array("idContoCorrente", "nomeContoCorrente", "descrizioneContoCorrente", "dataCreazione", "dataInizio", "dataFine")
        );
    }
}

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: inserisciContoCorrente
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('inserisciContoCorrente')) {
    function inserisciContoCorrente($nomeContoCorrente, $descrizioneContoCorrente, $dataInizio, $dataFine)
    {
        verificaValiditaToken();


        // Inserimento nuovo conto
        $sqlInsert = "INSERT INTO " . PREFISSO_TAVOLA . "_conti_corrente (idContoCorrente, nomeContoCorrente, descrizioneContoCorrente, dataInizio, dataFine) VALUES (:idContoCorrente, :nomeContoCorrente, :descrizione, :dataInizio, :dataFine)";

        generaLogSuBaseDati("DEBUG", $sqlInsert);

        $conn = apriConnessione();
        $stmtInsert = $conn->prepare($sqlInsert);
        $idContoCorrente = generaUUID();
        $stmtInsert->bindParam(':idContoCorrente', $idContoCorrente);
        $stmtInsert->bindParam(':nomeContoCorrente', $nomeContoCorrente);
        $stmtInsert->bindParam(':descrizione', $descrizioneContoCorrente);
        $stmtInsert->bindParam(':dataInizio', $dataInizio);
        $stmtInsert->bindParam(':dataFine', $dataFine);

        $stmtInsert->execute();

        chiudiConnessione($conn);
        return $idContoCorrente;
    }
}

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: modificaContoCorrente
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('modificaContoCorrente')) {
    function modificaContoCorrente($idContoCorrente, $nomeContoCorrente, $descrizioneContoCorrente, $dataInizio, $dataFine)
    {
        verificaValiditaToken();

        $sql = "UPDATE " . PREFISSO_TAVOLA . "_conti_corrente SET nomeContoCorrente = :nomeContoCorrente, descrizioneContoCorrente = :descrizioneContoCorrente, dataInizio = :dataInizio, dataFine = :dataFine WHERE idContoCorrente = :idContoCorrente AND dataEliminazione IS NULL";



        $conn = apriConnessione();
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':nomeContoCorrente', $nomeContoCorrente);
        $stmt->bindParam(':descrizioneContoCorrente', $descrizioneContoCorrente);
        $stmt->bindParam(':dataInizio', $dataInizio);
        $stmt->bindParam(':dataFine', $dataFine);

        $stmt->bindParam(':idContoCorrente', $idContoCorrente);



        $stmt->execute();
        $righeAggiornate = $stmt->rowCount();
        chiudiConnessione($conn);

        return $righeAggiornate > 0;
    }
}

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: getSingoloContoCorrente
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('getSingoloContoCorrente')) {
    function getSingoloContoCorrente($idContoCorrente)
    {
        verificaValiditaToken();

        $sql = "SELECT idContoCorrente, nomeContoCorrente, descrizioneContoCorrente, dataCreazione, dataInizio, dataFine FROM " . PREFISSO_TAVOLA . "_conti_corrente WHERE idContoCorrente = :idContoCorrente AND dataEliminazione IS NULL";



        $conn = apriConnessione();
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':idContoCorrente', $idContoCorrente);
        $stmt->execute();

        $result = $stmt->fetchAll();
        chiudiConnessione($conn);



        return restituisciOggettoFiltrato($result, array("idContoCorrente", "nomeContoCorrente", "descrizioneContoCorrente", "dataInizio", "dataCreazione", "dataFine"))[0];
    }
}


/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: eliminaContoCorrente
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('eliminaContoCorrente')) {
    function eliminaContoCorrente($idContoCorrente)
    {
        verificaValiditaToken();

        $sql = "UPDATE " . PREFISSO_TAVOLA . "_conti_corrente SET dataEliminazione = CURRENT_TIMESTAMP WHERE idContoCorrente = :idContoCorrente AND dataEliminazione IS NULL";



        $conn = apriConnessione();
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':idContoCorrente', $idContoCorrente);
        $stmt->execute();

        $righeAggiornate = $stmt->rowCount();
        chiudiConnessione($conn);

        return $righeAggiornate > 0;
    }
}


/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: getListaCategorieByContoCorrente
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('getListaCategorieByContoCorrente')) {
    function getListaCategorieByContoCorrente($idContoCorrente)
    {
        verificaValiditaToken();

        $sql = "SELECT c.idCategoriaOperazione, c.idCategoriaOperazionePadre, c.idContoCorrente, c.nomeCategoria, c.descrizioneCategoria, c.iconaCategoria, c.coloreCategoria, c.isEsclusaDalTotale, c.dataCreazione, p.nomeCategoria AS nomeCategoriaPadre FROM " . PREFISSO_TAVOLA . "_categorie_operazioni c LEFT JOIN " . PREFISSO_TAVOLA . "_categorie_operazioni p ON c.idCategoriaOperazionePadre = p.idCategoriaOperazione WHERE c.idContoCorrente = :idContoCorrente AND c.dataEliminazione IS NULL ORDER BY c.nomeCategoria ASC";



        $conn = apriConnessione();
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':idContoCorrente', $idContoCorrente);
        $stmt->execute();

        $result = $stmt->fetchAll();
        chiudiConnessione($conn);

        return restituisciOggettoFiltrato($result, array("nomeCategoriaPadre", "idCategoriaOperazione", "idCategoriaOperazionePadre", "idContoCorrente", "nomeCategoria", "descrizioneCategoria", "coloreCategoria", "iconaCategoria", "isEsclusaDalTotale", "dataCreazione"));
    }
}


/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: inserisciCategoria
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('inserisciCategoria')) {
    function inserisciCategoria($idContoCorrente, $nomeCategoria, $descrizioneCategoria, $coloreCategoria, $iconaCategoria, $isEsclusaDalTotale, $idCategoriaOperazionePadre)
    {
        verificaValiditaToken();

        $conn = apriConnessione();

        $sqlInsert = "INSERT INTO " . PREFISSO_TAVOLA . "_categorie_operazioni (idCategoriaOperazione, idContoCorrente, nomeCategoria, descrizioneCategoria, coloreCategoria, iconaCategoria, idCategoriaOperazionePadre, isEsclusaDalTotale) VALUES (:idCategoriaOperazione, :idContoCorrente, :nomeCategoria, :descrizioneCategoria, :coloreCategoria, :iconaCategoria, :idCategoriaOperazionePadre, :isEsclusaDalTotale)";

        generaLogSuBaseDati("DEBUG", $sqlInsert);

        $stmtInsert = $conn->prepare($sqlInsert);
        $idCategoriaOperazione = generaUUID();
        $stmtInsert->bindParam(':idCategoriaOperazione', $idCategoriaOperazione);
        $stmtInsert->bindParam(':idContoCorrente', $idContoCorrente);
        $stmtInsert->bindParam(':nomeCategoria', $nomeCategoria);
        $stmtInsert->bindParam(':descrizioneCategoria', $descrizioneCategoria);
        $stmtInsert->bindParam(':coloreCategoria', $coloreCategoria);
        $stmtInsert->bindParam(':iconaCategoria', $iconaCategoria);
        $stmtInsert->bindParam(':idCategoriaOperazionePadre', $idCategoriaOperazionePadre);
        $stmtInsert->bindParam(':isEsclusaDalTotale', $isEsclusaDalTotale);
        $stmtInsert->execute();


        chiudiConnessione($conn);
        return $idCategoriaOperazione;
    }
}

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: modificaCategoria
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('modificaCategoria')) {
    function modificaCategoria($idCategoriaOperazione, $nomeCategoria, $descrizioneCategoria, $coloreCategoria, $iconaCategoria, $isEsclusaDalTotale, $idCategoriaOperazionePadre)
    {
        verificaValiditaToken();

        $sql = "UPDATE " . PREFISSO_TAVOLA . "_categorie_operazioni SET nomeCategoria = :nomeCategoria, descrizioneCategoria = :descrizioneCategoria, coloreCategoria = :coloreCategoria, iconaCategoria = :iconaCategoria, idCategoriaOperazionePadre = :idCategoriaOperazionePadre, isEsclusaDalTotale = :isEsclusaDalTotale WHERE idCategoriaOperazione = :idCategoriaOperazione AND dataEliminazione IS NULL";



        $conn = apriConnessione();
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':nomeCategoria', $nomeCategoria);
        $stmt->bindParam(':descrizioneCategoria', $descrizioneCategoria);
        $stmt->bindParam(':coloreCategoria', $coloreCategoria);
        $stmt->bindParam(':iconaCategoria', $iconaCategoria);
        $stmt->bindParam(':idCategoriaOperazionePadre', $idCategoriaOperazionePadre);
        $stmt->bindParam(':isEsclusaDalTotale', $isEsclusaDalTotale);
        $stmt->bindParam(':idCategoriaOperazione', $idCategoriaOperazione);

        $stmt->execute();
        $righeAggiornate = $stmt->rowCount();
        chiudiConnessione($conn);

        return $righeAggiornate > 0;
    }
}


/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: eliminaCategoria
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('eliminaCategoria')) {
    function eliminaCategoria($idCategoriaOperazione)
    {
        verificaValiditaToken();

        $sql = "UPDATE " . PREFISSO_TAVOLA . "_categorie_operazioni SET dataEliminazione = CURRENT_TIMESTAMP WHERE idCategoriaOperazione = :idCategoriaOperazione AND dataEliminazione IS NULL";



        $conn = apriConnessione();
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':idCategoriaOperazione', $idCategoriaOperazione);
        $stmt->execute();

        $righeAggiornate = $stmt->rowCount();
        chiudiConnessione($conn);

        return $righeAggiornate > 0;
    }
}


/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: getSingolaCategoria
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('getSingolaCategoria')) {
    function getSingolaCategoria($idCategoriaOperazione)
    {
        verificaValiditaToken();

        $sql = "SELECT idCategoriaOperazione, idCategoriaOperazionePadre, idContoCorrente, nomeCategoria, descrizioneCategoria, coloreCategoria, iconaCategoria, isEsclusaDalTotale, dataCreazione FROM " . PREFISSO_TAVOLA . "_categorie_operazioni WHERE idCategoriaOperazione = :idCategoriaOperazione AND dataEliminazione IS NULL";



        $conn = apriConnessione();
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':idCategoriaOperazione', $idCategoriaOperazione);
        $stmt->execute();

        $result = $stmt->fetchAll();
        chiudiConnessione($conn);

        return restituisciOggettoFiltrato($result, array("idCategoriaOperazione", "idCategoriaOperazionePadre", "idContoCorrente", "nomeCategoria", "descrizioneCategoria", "coloreCategoria", "iconaCategoria", "isEsclusaDalTotale", "dataCreazione"))[0];
    }
}

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: getOperazioni
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('getOperazioni')) {
    function getOperazioni($idContoCorrente)
    {
        verificaValiditaToken();

        $sql = "SELECT o.idOperazione, co.nomeCategoria, co.descrizioneCategoria, co.coloreCategoria, co.iconaCategoria, co.isEsclusaDalTotale, u.nome, u.cognome, o.idContoCorrente, o.idCategoriaOperazione, co.idCategoriaOperazionePadre AS idCategoriaPadre, cop.nomeCategoria AS nomeCategoriaPadre, o.idUtente, o.dataInserimento, o.isResiduo, o.valore, o.note, o.dataOperazione FROM " . PREFISSO_TAVOLA . "_operazioni o, " . PREFISSO_TAVOLA . "_categorie_operazioni co LEFT JOIN " . PREFISSO_TAVOLA . "_categorie_operazioni cop ON co.idCategoriaOperazionePadre = cop.idCategoriaOperazione, " . PREFISSO_TAVOLA . "_conti_corrente cc, " . PREFISSO_TAVOLA . "_utenti u WHERE u.idUtente = o.idUtente AND o.idCategoriaOperazione = co.idCategoriaOperazione AND o.idContoCorrente = cc.idContoCorrente AND cc.dataEliminazione IS NULL AND o.idContoCorrente = :idContoCorrente AND o.dataEliminazione IS NULL ORDER BY o.dataOperazione DESC";



        $conn = apriConnessione();
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':idContoCorrente', $idContoCorrente);
        $stmt->execute();
        $result = $stmt->fetchAll();
        chiudiConnessione($conn);

        $array = [];
        foreach ($result as $value) {
            $tmp = $value;
            $tmp["nome"] = decifraStringa($value["nome"]);
            $tmp["cognome"] = decifraStringa($value["cognome"]);
            array_push($array, $tmp);
        }

        return restituisciOggettoFiltrato($array, array("idCategoriaPadre", "nomeCategoriaPadre", "idOperazione", "idContoCorrente", "idCategoriaOperazione", "idUtente", "dataInserimento", "nome", "cognome", "nomeCategoria", "descrizioneCategoria", "coloreCategoria", "iconaCategoria", "isEsclusaDalTotale", "isResiduo", "valore", "note", "dataOperazione"));
    }
}

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: getSingolaOperazione
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('getSingolaOperazione')) {
    function getSingolaOperazione($idOperazione)
    {
        verificaValiditaToken();

        $sql = "SELECT idOperazione, nomeCategoria, descrizioneCategoria, coloreCategoria, iconaCategoria, isEsclusaDalTotale, nome, cognome, o.idContoCorrente, o.idCategoriaOperazione, o.idUtente, o.dataInserimento, isResiduo, valore, note, dataOperazione FROM " . PREFISSO_TAVOLA . "_operazioni o, " . PREFISSO_TAVOLA . "_categorie_operazioni co," . PREFISSO_TAVOLA . "_utenti u WHERE u.idUtente = o.idUtente AND o.idCategoriaOperazione = co.idCategoriaOperazione AND o.idOperazione = :idOperazione AND o.dataEliminazione IS NULL ORDER BY dataOperazione DESC";



        $conn = apriConnessione();
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':idOperazione', $idOperazione);
        $stmt->execute();
        $result = $stmt->fetchAll();
        chiudiConnessione($conn);

        $array = [];
        foreach ($result as $value) {
            $tmp = $value;
            $tmp["nome"] = decifraStringa($value["nome"]);
            $tmp["cognome"] = decifraStringa($value["cognome"]);
            array_push($array, $tmp);
        }

        return restituisciOggettoFiltrato($array, array("idContoCorrente", "idCategoriaOperazione", "idUtente", "dataInserimento", "nome", "cognome", "nomeCategoria", "descrizioneCategoria", "coloreCategoria", "iconaCategoria", "isEsclusaDalTotale", "isResiduo", "valore", "note", "dataOperazione"))[0];
    }
}

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: inserisciOperazione
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('inserisciOperazione')) {
    function inserisciOperazione($idContoCorrente, $idCategoriaOperazione, $valore, $idUtente, $dataOperazione, $isResiduo, $note)
    {
        verificaValiditaToken();

        $conn = apriConnessione();

        $sqlInsert = "INSERT INTO " . PREFISSO_TAVOLA . "_operazioni (idOperazione, idCategoriaOperazione, idContoCorrente, valore, idUtente, dataOperazione, isResiduo, note) VALUES (:idOperazione, :idCategoriaOperazione, :idContoCorrente, :valore, :idUtente, :dataOperazione, :isResiduo, :note)";

        generaLogSuBaseDati("DEBUG", $sqlInsert);
        generaLogSuFile($dataOperazione);

        $stmtInsert = $conn->prepare($sqlInsert);
        $idOperazione = generaUUID();
        $stmtInsert->bindParam(':idOperazione', $idOperazione);
        $stmtInsert->bindParam(':idContoCorrente', $idContoCorrente);
        $stmtInsert->bindParam(':idCategoriaOperazione', $idCategoriaOperazione);
        $stmtInsert->bindParam(':valore', $valore);
        $stmtInsert->bindParam(':idUtente', $idUtente);
        $stmtInsert->bindParam(':dataOperazione', $dataOperazione);
        $stmtInsert->bindParam(':isResiduo', $isResiduo);
        $stmtInsert->bindParam(':note', $note);
        $stmtInsert->execute();


        chiudiConnessione($conn);
        return $idCategoriaOperazione;
    }
}

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: modificaOperazione
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('modificaOperazione')) {
    function modificaOperazione(
        $idOperazione,
        $idCategoriaOperazione,
        $valore,
        $idUtente,
        $dataOperazione,
        $isResiduo,
        $note
    ) {
        verificaValiditaToken();

        $conn = apriConnessione();

        $sqlUpdate = " UPDATE " . PREFISSO_TAVOLA . "_operazioni SET idUtente = :idUtente, idCategoriaOperazione = :idCategoriaOperazione, valore = :valore, dataOperazione = :dataOperazione, isResiduo = :isResiduo, note = :note WHERE idOperazione = :idOperazione AND dataEliminazione IS NULL";

        $stmtUpdate = $conn->prepare($sqlUpdate);

        $stmtUpdate->bindParam(':idOperazione', $idOperazione);
        $stmtUpdate->bindParam(':idCategoriaOperazione', $idCategoriaOperazione);
        $stmtUpdate->bindParam(':valore', $valore);
        $stmtUpdate->bindParam(':dataOperazione', $dataOperazione);
        $stmtUpdate->bindParam(':isResiduo', $isResiduo);
        $stmtUpdate->bindParam(':note', $note);
        $stmtUpdate->bindParam(':idUtente', $idUtente);

        $stmtUpdate->execute();

        $righeAggiornate = $stmtUpdate->rowCount();

        chiudiConnessione($conn);

        return $righeAggiornate;
    }
}

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: eliminaOperazione
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

if (!function_exists('eliminaOperazione')) {
    function eliminaOperazione($idOperazione)
    {
        verificaValiditaToken();

        $conn = apriConnessione();

        $sqlUpdate = "UPDATE " . PREFISSO_TAVOLA . "_operazioni SET dataEliminazione = CURRENT_TIMESTAMP WHERE idOperazione = :idOperazione AND dataEliminazione IS NULL";

        $stmtUpdate = $conn->prepare($sqlUpdate);

        $stmtUpdate->bindParam(':idOperazione', $idOperazione);
        $stmtUpdate->execute();

        $righeAggiornate = $stmtUpdate->rowCount();

        chiudiConnessione($conn);

        return $righeAggiornate;
    }
}

if (!function_exists('inserimentoRapido')) {
    function inserimentoRapido($idContoCorrente, $idUtente, $dataOperazione, $note)
    {
        verificaValiditaToken();

        $conn = apriConnessione();

        $sqlInsert = "
            INSERT INTO " . PREFISSO_TAVOLA . "_operazioni 
            (idOperazione, idCategoriaOperazione, idContoCorrente, valore, idUtente, dataOperazione, isResiduo, note)
            SELECT 
                UUID() as idOperazione,
                cbm.idCategoriaOperazione,
                cbm.idContoCorrente,
                cbm.budget as valore,
                cbm.idUtente,
                :dataOperazione as dataOperazione,
                0 as isResiduo,
                :note as note
            FROM " . PREFISSO_TAVOLA . "_categorie_budget_mensile cbm
            WHERE 
                cbm.idContoCorrente = :idContoCorrente
                AND cbm.idUtente = :idUtente
                AND cbm.dataEliminazione IS NULL
        ";

        generaLogSuBaseDati("DEBUG", $sqlInsert);
        generaLogSuFile($dataOperazione);

        $stmtInsert = $conn->prepare($sqlInsert);

        $stmtInsert->bindParam(':idContoCorrente', $idContoCorrente);
        $stmtInsert->bindParam(':idUtente', $idUtente);
        $stmtInsert->bindParam(':dataOperazione', $dataOperazione);
        $stmtInsert->bindParam(':note', $note);


        $stmtInsert->execute();

        $righeInserite = $stmtInsert->rowCount();

        chiudiConnessione($conn);

        return $righeInserite;
    }
}

/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
Funzione: getGiacenzaMedia
------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

function getGiacenzaMedia($idContoCorrente, $idCategoriaOperazione = null)
{
    verificaValiditaToken();
    $conn = apriConnessione();

    $sql = "SELECT
        c.giorno,
        (
            SELECT COALESCE(SUM(o.valore), 0)
            FROM " . PREFISSO_TAVOLA . "_operazioni o
            JOIN " . PREFISSO_TAVOLA . "_categorie_operazioni co
                ON o.idCategoriaOperazione = co.idCategoriaOperazione
            WHERE o.dataEliminazione IS NULL
              AND o.idContoCorrente = :idContoCorrente ";

    if ($idCategoriaOperazione != null) {
        $sql .= " AND (o.idCategoriaOperazione = :idCategoriaOperazione OR co.idCategoriaOperazionePadre = :idCategoriaOperazione) ";
    }

    $sql .= " AND o.dataOperazione < DATE_ADD(c.giorno, INTERVAL 1 DAY)
        ) AS saldo
    FROM (
        SELECT
            DATE_ADD(
                (
                    SELECT MIN(DATE(o.dataOperazione))
                    FROM " . PREFISSO_TAVOLA . "_operazioni o
                    WHERE o.dataEliminazione IS NULL
                      AND o.idContoCorrente = :idContoCorrente ";

    if ($idCategoriaOperazione != null) {
        $sql .= " AND o.idCategoriaOperazione = :idCategoriaOperazione ";
    }

    $sql .= " ),
                INTERVAL n DAY
            ) AS giorno
        FROM (
            SELECT 
                a.a + b.a * 10 + c.a * 100 + d.a * 1000 AS n
            FROM
                (SELECT 0 a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4
                 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) a,
                (SELECT 0 a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4
                 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) b,
                (SELECT 0 a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4
                 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) c,
                (SELECT 0 a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4
                 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) d
        ) numeri
        WHERE DATE_ADD(
                (
                    SELECT MIN(DATE(o.dataOperazione))
                    FROM " . PREFISSO_TAVOLA . "_operazioni o
                    WHERE o.dataEliminazione IS NULL
                      AND o.idContoCorrente = :idContoCorrente ";

    if ($idCategoriaOperazione != null) {
        $sql .= " AND o.idCategoriaOperazione = :idCategoriaOperazione ";
    }

    $sql .= " ),
                INTERVAL n DAY
            ) <= (
                SELECT LEAST(
                    CURDATE(),
                    DATE(cn.dataFine)
                )
                FROM " . PREFISSO_TAVOLA . "_conti_corrente cn
                WHERE cn.idContoCorrente = :idContoCorrente 
                  AND cn.dataEliminazione IS NULL
            )
    ) c
    ORDER BY c.giorno;";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':idContoCorrente', $idContoCorrente);
    if ($idCategoriaOperazione != null) {
        $stmt->bindParam(':idCategoriaOperazione', $idCategoriaOperazione);
    }
    $stmt->execute();

    $result = $stmt->fetchAll();
    chiudiConnessione($conn);

    return restituisciOggettoFiltrato($result, ["saldo", "giorno"]);
}
