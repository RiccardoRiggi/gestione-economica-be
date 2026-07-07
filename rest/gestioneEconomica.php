<?php

include './importManager.php';
include '../services/gestioneEconomicaService.php';

try {

    switch ($_GET["nomeMetodo"]) {
        case 'getCategorieBudgetMensileByContoCorrente':

            verificaMetodoHttp("GET");
            $response = getCategorieBudgetMensileByContoCorrente(recuperaParametroGet("idContoCorrente"));
            http_response_code(200);
            exit(json_encode($response));

        case 'getCategoriaBudgetMensile':

            verificaMetodoHttp("GET");
            $response = getCategoriaBudgetMensile(recuperaParametroGet("idContoCorrente"), recuperaParametroGet("idCategoriaOperazione"));
            http_response_code(200);
            exit(json_encode($response));

        case 'inserisciCategoriaBudgetMensile':

            verificaMetodoHttp("POST");
            $id = inserisciCategoriaBudgetMensile(recuperaParametroJsonBody("idContoCorrente"), recuperaParametroJsonBody("idCategoriaOperazione"), recuperaParametroJsonBody("idUtente"), recuperaParametroJsonBody("budget"));
            http_response_code(200);
            exit(json_encode($id));

        case 'modificaCategoriaBudgetMensile':

            verificaMetodoHttp("PUT");
            modificaCategoriaBudgetMensile(recuperaParametroJsonBody("idContoCorrente"), recuperaParametroJsonBody("idCategoriaOperazione"), recuperaParametroJsonBody("idUtente"), recuperaParametroJsonBody("budget"));
            http_response_code(200);
            exit(json_encode(true));

        case 'eliminaCategoriaBudgetMensile':

            verificaMetodoHttp("DELETE");
            eliminaCategoriaBudgetMensile(recuperaParametroJsonBody("idContoCorrente"), recuperaParametroJsonBody("idCategoriaOperazione"), recuperaParametroJsonBody("idUtente"));
            http_response_code(200);
            exit(json_encode(true));

        case 'getListaContiCorrente':

            verificaMetodoHttp("GET");
            $response = getListaContiCorrente();
            http_response_code(200);
            exit(json_encode($response));

        case 'getSingoloContoCorrente':

            verificaMetodoHttp("GET");
            $response = getSingoloContoCorrente(recuperaParametroGet("idContoCorrente"));
            http_response_code(200);
            exit(json_encode($response));

        case 'inserisciContoCorrente':

            verificaMetodoHttp("POST");
            $id = inserisciContoCorrente(recuperaParametroJsonBody("nomeContoCorrente"), recuperaParametroJsonBody("descrizioneContoCorrente"), recuperaParametroJsonBody("dataInizio"), recuperaParametroJsonBody("dataFine"));
            http_response_code(200);
            exit(json_encode($id));

        case 'modificaContoCorrente':

            verificaMetodoHttp("PUT");
            modificaContoCorrente(recuperaParametroJsonBody("idContoCorrente"), recuperaParametroJsonBody("nomeContoCorrente"), recuperaParametroJsonBody("descrizioneContoCorrente"), recuperaParametroJsonBody("dataInizio"), recuperaParametroJsonBody("dataFine"));
            http_response_code(200);
            exit(json_encode(true));

        case 'eliminaContoCorrente':

            verificaMetodoHttp("DELETE");
            eliminaContoCorrente(recuperaParametroGet("idContoCorrente"));
            http_response_code(200);
            exit(json_encode(true));

        case 'getListaCategorieByContoCorrente':

            verificaMetodoHttp("GET");
            $response = getListaCategorieByContoCorrente(recuperaParametroGet("idContoCorrente"));
            http_response_code(200);
            exit(json_encode($response));

        case 'getSingolaCategoria':

            verificaMetodoHttp("GET");
            $response = getSingolaCategoria(recuperaParametroGet("idCategoriaOperazione"));
            http_response_code(200);
            exit(json_encode($response));

        case 'inserisciCategoria':

            verificaMetodoHttp("POST");
            $idPadre = getParametroJsonBody("idCategoriaOperazionePadre");
            $id = inserisciCategoria(recuperaParametroJsonBody("idContoCorrente"), recuperaParametroJsonBody("nomeCategoria"), recuperaParametroJsonBody("descrizioneCategoria"), recuperaParametroJsonBody("coloreCategoria"), recuperaParametroJsonBody("iconaCategoria"), recuperaParametroJsonBody("isEsclusaDalTotale"), $idPadre);
            http_response_code(200);
            exit(json_encode($id));

        case 'modificaCategoria':

            verificaMetodoHttp("PUT");
            $idPadre = getParametroJsonBody("idCategoriaOperazionePadre");
            modificaCategoria(recuperaParametroJsonBody("idCategoriaOperazione"), recuperaParametroJsonBody("nomeCategoria"), recuperaParametroJsonBody("descrizioneCategoria"), recuperaParametroJsonBody("coloreCategoria"), recuperaParametroJsonBody("iconaCategoria"), recuperaParametroJsonBody("isEsclusaDalTotale"), $idPadre);
            http_response_code(200);
            exit(json_encode(true));

        case 'eliminaCategoria':

            verificaMetodoHttp("DELETE");
            eliminaCategoria(recuperaParametroGet("idCategoriaOperazione"));
            http_response_code(200);
            exit(json_encode(true));

        case 'getOperazioni':

            verificaMetodoHttp("GET");
            $response = getOperazioni(recuperaParametroGet("idContoCorrente"));
            http_response_code(200);
            exit(json_encode($response));

        case 'getSingolaOperazione':

            verificaMetodoHttp("GET");
            $response = getSingolaOperazione(recuperaParametroGet("idOperazione"));
            http_response_code(200);
            exit(json_encode($response));

        case 'inserisciOperazione':

            verificaMetodoHttp("POST");
            inserisciOperazione(recuperaParametroJsonBody("idContoCorrente"), recuperaParametroJsonBody("idCategoriaOperazione"), recuperaParametroJsonBody("valore"), recuperaParametroJsonBody("idUtente"), recuperaParametroJsonBody("dataOperazione"), recuperaParametroJsonBody("isResiduo"), recuperaParametroJsonBody("note"));
            http_response_code(200);
            exit(json_encode(true));

        case 'inserimentoRapido':

            verificaMetodoHttp("POST");
            inserimentoRapido(recuperaParametroJsonBody("idContoCorrente"), recuperaParametroJsonBody("idUtente"), recuperaParametroJsonBody("dataOperazione"), recuperaParametroJsonBody("note"));
            http_response_code(200);
            exit(json_encode(true));

        case 'modificaOperazione':

            verificaMetodoHttp("PUT");
            modificaOperazione(recuperaParametroJsonBody("idOperazione"), recuperaParametroJsonBody("idCategoriaOperazione"), recuperaParametroJsonBody("valore"), recuperaParametroJsonBody("idUtente"), recuperaParametroJsonBody("dataOperazione"), recuperaParametroJsonBody("isResiduo"), recuperaParametroJsonBody("note"));
            http_response_code(200);
            exit(json_encode(true));

        case 'eliminaOperazione':

            verificaMetodoHttp("DELETE");
            eliminaOperazione(recuperaParametroGet("idOperazione"));
            http_response_code(200);
            exit(json_encode(true));

        case 'getGiacenzaMedia':

            verificaMetodoHttp("GET");
            $response = getGiacenzaMedia(recuperaParametroGet("idContoCorrente"), isset($_GET["idCategoriaOperazione"]) ? $_GET["idCategoriaOperazione"] : null);
            http_response_code(200);
            exit(json_encode($response));

        default:
            throw new OtterGuardianException(500, "Metodo non implementato");
            exit(null);
    }
} catch (AccessoNonAutorizzatoLoginException $e) {
    httpAccessoNonAutorizzatoLogin();
} catch (AccessoNonAutorizzatoException $e) {
    httpAccessoNonAutorizzato();
} catch (MetodoHttpErratoException $e) {
    httpMetodoHttpErrato();
} catch (ErroreServerException $e) {
    httpErroreServer($e->getMessage());
} catch (OtterGuardianException $e) {
    http_response_code($e->getStatus());
    $oggetto = new stdClass();
    $oggetto->codice = $e->getStatus();
    $oggetto->descrizione = $e->getMessage();
    exit(json_encode($oggetto));
} catch (Exception $e) {
    generaLogSuFile("Errore sconosciuto: " . $e->getMessage());
    httpErroreServer("Errore sconosciuto");
}
