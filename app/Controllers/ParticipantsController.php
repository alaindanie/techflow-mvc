<?php
// ParticipantsController - front actions for participants (create, store, edit, delete)
require_once __DIR__ . '/../Models/ParticipantModel.php';
require_once __DIR__ . '/../Models/EventModel.php';
require_once __DIR__ . '/../config/database.php';

class ParticipantsController
{
    public function index()
    {
        // Normalize old routes that point to `?url=participants` to the existing front view
        // Prefer direct include if the view exists to avoid an extra redirect when possible.
        $frontView = defined('APP_ROOT') ? APP_ROOT . '/app/views/front/participant list.php' : __DIR__ . '/../../views/front/participant list.php';
        if (is_readable($frontView)) {
            require $frontView;
            return;
        }
        header('Location: ?url=participant list');
        exit;
    }

    public function create()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        $form_errors = $_SESSION['form_errors'] ?? [];
        $form_old = $_SESSION['form_old'] ?? [];
        $form_success = $_SESSION['form_success'] ?? null;
        unset($_SESSION['form_errors'], $_SESSION['form_old'], $_SESSION['form_success']);

        try {
            $m = new EventModel();
            $events = $m->getAll();
        } catch (Exception $e) {
            $events = [];
        }

        $view = defined('APP_ROOT') ? APP_ROOT . '/app/views/front/participant form.php' : __DIR__ . '/../../views/front/participant form.php';
        require_once $view;
    }

    public function store()
    {
        $isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
            || (isset($_SERVER['HTTP_ACCEPT']) && stripos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                http_response_code(405);
                echo json_encode(['success' => false, 'error' => 'Méthode non autorisée']);
            } else {
                header('Location: ?url=participant list');
            }
            exit;
        }

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $metier = trim($_POST['metier'] ?? '');
        $tel = trim($_POST['tel'] ?? '');
        $date_inscription = trim($_POST['date'] ?? null);
        $statut = trim($_POST['statut'] ?? 'actif');
        $event_id = isset($_POST['event_id']) && $_POST['event_id'] !== '' ? (int)$_POST['event_id'] : null;

        $errors = [];
        if ($nom === '') $errors['nom'] = 'Nom requis';
        if ($prenom === '') $errors['prenom'] = 'Prénom requis';
        if ($email === '') $errors['email'] = 'Email requis';
        if ($metier === '') $errors['metier'] = 'Métier requis';

        if (!empty($errors)) {
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                http_response_code(400);
                echo json_encode(['success' => false, 'errors' => $errors]);
                exit;
            }
            if (session_status() !== PHP_SESSION_ACTIVE) session_start();
            $_SESSION['form_errors'] = $errors;
            $_SESSION['form_old'] = $_POST;
            header('Location: ?url=participants/create');
            exit;
        }

        try {
            $model = new ParticipantModel();
            $name = trim($nom . ' ' . $prenom);
            $participantId = $model->create([
                'name' => $name,
                'email' => $email,
                'metier' => $metier,
                'tel' => $tel,
                'date_inscription' => $date_inscription,
                'statut' => $statut
            ]);

            if ($participantId && $event_id) {
                try {
                    $pdo = DatabaseConfig::getConnection();
                    $stmt = $pdo->prepare('INSERT INTO participant_events (event_id, participant_id) VALUES (?, ?)');
                    $stmt->execute([$event_id, $participantId]);
                } catch (Exception $e) {
                    // ignore linking errors
                }
            }

            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => true, 'id' => $participantId]);
                exit;
            }

            if (session_status() !== PHP_SESSION_ACTIVE) session_start();
            $_SESSION['form_success'] = 'Participant créé.';
            header('Location: ?url=participant list');
            exit;
        } catch (Exception $e) {
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                http_response_code(500);
                echo json_encode(['success' => false, 'error' => $e->getMessage()]);
                exit;
            }
            if (session_status() !== PHP_SESSION_ACTIVE) session_start();
            $_SESSION['form_errors'] = ['general' => 'Erreur serveur: ' . $e->getMessage()];
            $_SESSION['form_old'] = $_POST;
            header('Location: ?url=participants/create');
            exit;
        }
    }

    public function edit()
    {
        // If GET -> render edit form HTML for modal
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            if ($id <= 0) { echo 'ID invalide'; return; }
            try {
                $model = new ParticipantModel();
                $p = $model->find($id);
            } catch (Exception $e) { $p = null; }
            $name = $p['name'] ?? '';
            $email = $p['email'] ?? '';
            $tel = $p['tel'] ?? '';
            $metier = $p['metier'] ?? '';
            $date_inscription = $p['date_inscription'] ?? '';
            $statut = $p['statut'] ?? '';
            // Render a small form with client JS that submits JSON and shows server-side validation errors
            echo '<div class="modal-form-panel" style="max-width:720px;margin:0 auto;color:#0f172a;font-family:Inter,system-ui,Arial,sans-serif">';
                        echo '<h3 style="margin-top:0">Modifier le participant</h3>';
                        // styles to ensure modal form matches backoffice look and add styled background panel
                        echo <<<'CSS'
<style>
    .modal-form-panel { background: #ffffff; border-radius:14px; box-shadow: 0 10px 30px rgba(2,6,23,0.12); padding:20px; }
    .modal-form-panel h3 { margin-top:0; color:#0f172a }
    #editParticipantForm { font-family: Inter, system-ui, Arial, sans-serif; color:#0f172a; }
    #editParticipantForm input[type="text"], #editParticipantForm input[type="email"], #editParticipantForm input[type="date"]{ padding:10px;border-radius:10px;border:1px solid #e6e9ef;width:100%;box-sizing:border-box;background:#fff }
    #editParticipantForm input.is-invalid{ border-color: #991b1b; box-shadow: 0 6px 18px rgba(153,27,27,0.06); }
    #editParticipantForm label { font-size:0.95rem; color:#0f172a;display:block;margin-bottom:6px }
    #editParticipantForm .field-error{ color:#9b1c1c; margin-top:6px; font-size:0.88rem }
    #editParticipantForm .modal-btn{ display:inline-flex; align-items:center; gap:8px; border-radius:10px; padding:8px 12px; font-weight:700; cursor:pointer }
    #editParticipantForm .save-btn{ background: linear-gradient(90deg,#6d6be7,#6a5eea); color:#fff; border:none }
    #editParticipantForm .cancel-btn{ background:#f3f4f6; color:#0f172a; border:1px solid rgba(15,23,42,0.04) }
    #editParticipantForm input:focus{ outline: none; box-shadow: 0 6px 18px rgba(99,102,241,0.08) }
    @media (max-width:600px){ .modal-form-panel{ padding:12px } #editParticipantForm{ padding:6px } #editParticipantForm .modal-btn{ width:100%; justify-content:center } }
</style>
CSS;
            echo '<form id="editParticipantForm" method="post" action="?url=participants/edit">';
            echo '<input type="hidden" name="id" value="'.htmlspecialchars($id).'">';
            echo '<div style="margin-bottom:10px"><label>Nom complet<br><input name="name" type="text" value="'.htmlspecialchars($name).'" style="width:100%;padding:8px;border-radius:6px;border:1px solid #ddd"></label></div>';
            echo '<div style="margin-bottom:10px"><label>Email<br><input name="email" type="email" value="'.htmlspecialchars($email).'" style="width:100%;padding:8px;border-radius:6px;border:1px solid #ddd"></label></div>';
            echo '<div style="margin-bottom:10px"><label>Téléphone<br><input name="tel" type="text" value="'.htmlspecialchars($tel).'" style="width:100%;padding:8px;border-radius:6px;border:1px solid #ddd"></label></div>';
            echo '<div style="margin-bottom:10px"><label>Métier<br><input name="metier" type="text" value="'.htmlspecialchars($metier).'" style="width:100%;padding:8px;border-radius:6px;border:1px solid #ddd"></label></div>';
            echo '<div style="margin-bottom:10px"><label>Date inscription<br><input name="date_inscription" type="date" value="'.htmlspecialchars($date_inscription).'" style="width:100%;padding:8px;border-radius:6px;border:1px solid #ddd"></label></div>';
            echo '<div style="margin-bottom:10px"><label>Statut<br><input name="statut" type="text" value="'.htmlspecialchars($statut).'" style="width:100%;padding:8px;border-radius:6px;border:1px solid #ddd"></label></div>';
                        echo <<<'HTML'
<div style="display:flex;gap:10px;justify-content:flex-end;margin-top:12px">
    <button type="button" id="cancelBtn" class="modal-btn cancel-btn">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M6 6L18 18M6 18L18 6" stroke="#374151" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <span style="margin-left:8px">Annuler</span>
    </button>
    <button type="submit" id="saveBtn" class="modal-btn save-btn">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 5v14M5 12h14" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <span style="margin-left:8px">Enregistrer</span>
    </button>
</div>
HTML;
            echo '</form>';
                        // Inline JS to submit and display PHP validation errors
                        echo <<<'JS'
<script>
(function(){
    const form = document.getElementById("editParticipantForm");
    const cancel = document.getElementById("cancelBtn");
    const save = document.getElementById("saveBtn");
    function clearErrors(){ Array.from(form.querySelectorAll(".field-error")).forEach(e=>e.remove()); Array.from(form.querySelectorAll('.is-invalid')).forEach(function(i){ i.classList.remove('is-invalid'); }); }

    cancel.addEventListener("click", function(e){
        e.preventDefault();
        try{ if(window.parent && window.parent!==window){ window.parent.postMessage(JSON.stringify({type:"modal-close"}),"*"); return; } }catch(e){}
        try{
            var modalEl = document.getElementById('remoteModal');
            if(modalEl){ var bs = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl); bs.hide(); return; }
        }catch(err){}
        if(window.history && window.history.length>1) window.history.back();
    });

    form.addEventListener("submit", async function(e){
        e.preventDefault();
        clearErrors();
        save.disabled = true;
        const data = {};
        new FormData(form).forEach((v,k)=>data[k]=v);
        try{
            const res = await fetch(form.action, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(data)
            });
            const json = await res.json().catch(()=>null);
            if(res.ok && json && json.success){
                try{
                    if(window.parent && window.parent!==window){ window.parent.postMessage(JSON.stringify({type:'participant_updated', id: json.id || data.id || null}), '*'); return; }
                }catch(e){}
                try{ var modalEl = document.getElementById('remoteModal'); if(modalEl){ var bs = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl); bs.hide(); window.location.reload(); return; } }catch(err){}
                window.location.reload();
                return;
            }
                if(json && json.errors){
                for(const k in json.errors){
                    const field = form.querySelector('[name="'+k+'"]');
                    const inpWrap = field ? field.closest('div') : null;
                    if(field) field.classList.add('is-invalid');
                    if(inpWrap){ const err = document.createElement('div'); err.className = 'field-error'; err.style.color = '#991b1b'; err.style.marginTop = '6px'; err.textContent = json.errors[k]; inpWrap.appendChild(err); }
                }
            } else {
                alert((json && json.error) || 'Erreur lors de la sauvegarde');
            }
        }catch(err){
            alert('Erreur réseau: ' + (err.message||err));
        }finally{ save.disabled = false; }
    });
})();
</script>
JS;
            echo '</div>';
            return;
        }

        // POST (AJAX) -> validate and update (returns JSON)
        header('Content-Type: application/json; charset=utf-8');
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        if (!is_array($data)) $data = $_POST;

        $id = isset($data['id']) ? (int)$data['id'] : 0;
        if ($id <= 0) { http_response_code(400); echo json_encode(['success' => false, 'error' => 'ID invalide']); return; }

        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $tel = trim($data['tel'] ?? '');
        $metier = trim($data['metier'] ?? null);
        $date_inscription = trim($data['date_inscription'] ?? null);
        $statut = trim($data['statut'] ?? null);

        $errors = [];
        if ($name === '') $errors['name'] = 'Nom requis';
        if ($email === '') $errors['email'] = 'Email requis';
        if (!empty($errors)) { http_response_code(400); echo json_encode(['success' => false, 'errors' => $errors]); return; }

        try {
            $model = new ParticipantModel();
            $rows = $model->update($id, ['name' => $name, 'email' => $email, 'tel' => $tel, 'metier' => $metier, 'date_inscription' => $date_inscription, 'statut' => $statut]);
            echo json_encode(['success' => true, 'rows' => $rows, 'id' => $id]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function delete()
    {
        header('Content-Type: application/json; charset=utf-8');
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        if (!is_array($data)) $data = $_POST;

        $id = isset($data['id']) ? (int)$data['id'] : 0;
        if ($id <= 0) { http_response_code(400); echo json_encode(['success' => false, 'error' => 'ID invalide']); return; }

        try {
            $model = new ParticipantModel();
            $deleted = $model->delete($id);
            echo json_encode(['success' => (bool)$deleted, 'id' => $id]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function confirm_delete()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) { echo 'ID invalide'; return; }

        $escaped = htmlspecialchars((string)$id, ENT_QUOTES, 'UTF-8');
        echo '<div class="modal-form-panel confirm-delete" style="max-width:420px;margin:0 auto;color:#0f172a;font-family:Inter,system-ui,Arial,sans-serif;">';
        echo '<div style="display:flex;align-items:center;gap:12px;margin-bottom:8px">';
        echo '<div style="width:44px;height:44px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;background:linear-gradient(90deg,#fb7185,#ef4444);">';
        echo '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M3 6h18M8 6v12a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2V6M10 6V4a2 2 0 0 1 2-2h0a2 2 0 0 1 2 2v2" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
        echo '</div>';
        echo '<h3 style="margin:0;color:#b91c1c;font-size:1.15rem">Confirmer la suppression</h3>';
        echo '</div>';
        echo '<p class="confirm-body" style="margin-top:6px;color:#111827">Voulez-vous vraiment supprimer le participant <strong>#' . $escaped . '</strong> ? Cette action est irréversible.</p>';
        echo '<form id="confirmDeleteForm" method="post" action="?url=participants/delete">';
                // improve modal delete style
                echo <<<'CSS'
<style>
    .modal-form-panel.confirm-delete{ background:#ffffff; padding:20px 20px 16px 20px; border-radius:14px; box-shadow: 0 14px 40px rgba(2,6,23,0.12); }
    #confirmDeleteForm { font-family: Inter, system-ui, Arial, sans-serif; color:#0f172a; }
    .confirm-body{ color:#374151; margin-bottom:10px }
    #confirmDeleteForm .modal-btn{ display:inline-flex; align-items:center; gap:8px; border-radius:10px; padding:10px 14px; font-weight:700 }
    #confirmDeleteForm .delete-btn{ background: linear-gradient(90deg,#ef4444,#fb7185); color:#fff; border:none; box-shadow: 0 6px 18px rgba(239,68,68,0.18) }
    #confirmDeleteForm .cancel-btn{ background:#f3f4f6;border:1px solid rgba(15,23,42,0.04); color:#0f172a }
    #confirmDeleteForm .actions-row{ display:flex; justify-content:space-between; gap:12px; align-items:center }
    #confirmDeleteForm .actions-row .left { flex:1 }
    #confirmDeleteForm .actions-row .right { display:flex; gap:8px }
    @media (max-width:420px){ #confirmDeleteForm .modal-btn{ width:100%; justify-content:center } #confirmDeleteForm .actions-row{ flex-direction:column-reverse } }
</style>
CSS;
        echo '<input type="hidden" name="id" value="' . $escaped . '" />';
        echo '<div class="actions-row" style="margin-top:18px">';
        echo '<div class="left"></div>';
        echo '<div class="right">';
        echo '<button type="button" id="cancelBtn" class="modal-btn cancel-btn" style="margin-right:6px"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M6 6L18 18M6 18L18 6" stroke="#374151" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><span style="margin-left:8px">Annuler</span></button>';
        echo '<button type="submit" class="modal-btn delete-btn"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M3 6h18M8 6v12a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2V6M10 6V4a2 2 0 0 1 2-2h0a2 2 0 0 1 2 2v2" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg><span style="margin-left:8px">Supprimer</span></button>';
        echo '</div></div></form>';
        echo '<script> (function(){ const f=document.getElementById("confirmDeleteForm"); const cancel=document.getElementById("cancelBtn"); if(cancel) cancel.addEventListener("click", function(){ try{ if(window.parent && window.parent!==window){ window.parent.postMessage(JSON.stringify({type:"modal-close"}),"*"); return; } }catch(e){} try{ var modalEl = document.getElementById("remoteModal"); if(modalEl){ var bs = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl); bs.hide(); return; } }catch(err){} if(window.history && window.history.length>1) window.history.back(); }); if(f){ f.addEventListener("submit", async function(e){ e.preventDefault(); const btn=f.querySelector("button[type=submit]"); if(btn) btn.disabled=true; const fd=new FormData(f); try{ const res=await fetch(f.action||"?url=participants/delete", { method: f.method||"POST", body: fd, headers:{"X-Requested-With":"XMLHttpRequest","Accept":"application/json"} }); const j = await res.json().catch(()=>null); if(res.ok && j && j.success){ try{ if(window.parent && window.parent!==window){ window.parent.postMessage(JSON.stringify({type:"participant_deleted", id:'. $escaped .' }),"*"); return; } }catch(e){} try{ var modalEl = document.getElementById("remoteModal"); if(modalEl){ var bs = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl); bs.hide(); window.location.reload(); return; } }catch(err){} window.location.href = "?url=participant list"; } else { alert((j && j.error) || "Erreur lors de la suppression"); } }catch(err){ alert("Erreur réseau: " + (err.message||err)); } finally{ if(btn) btn.disabled=false; } }); } })(); </script>';
        echo '</div>';
    }
}
