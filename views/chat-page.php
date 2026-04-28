<div class="chat-shell">
  <header class="chat-topbar">
    <div class="brand-block">
      <div class="brand-mark">PC</div>
      <div>
        <div class="brand-title">Piattaforma Chat</div>
        <div class="brand-subtitle">Profilo di <?php echo htmlspecialchars($_SESSION['myName'] . ' ' . $_SESSION['mySurname'], ENT_QUOTES, 'UTF-8'); ?></div>
      </div>
    </div>

    <div id="demo2" class="selected-contact"></div>

    <div class="topbar-actions">
      <button type="button" name="btnMsg" onClick="window.location.reload();" class="btn btn-light position-relative refresh-btn">
        <i class="bi bi-arrow-clockwise"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
          <span id="num"></span>
          <span class="visually-hidden">unread messages</span>
        </span>
      </button>
      <a class="btn btn-outline-danger logout-btn" href="<?= BASE_URL ?>/fileLogout.php">
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
      </a>
    </div>
  </header>

  <main
    id="contenitore"
    class="chat-layout"
    data-user-id="<?= htmlspecialchars($_SESSION['id_contatto'], ENT_QUOTES, 'UTF-8') ?>"
    data-base-url="<?= BASE_URL ?>"
  >
    <aside id="idSide" class="contacts-sidebar">
      <div class="sidebar-header">
        <h2>Contatti</h2>
        <form id="formContatti" name="formContatti" action="" method="POST" class="contact-search">
          <input type="text" id="idInfo" name="idInfo" placeholder="Cerca contatto">
          <button type="submit" id="btnContatti" name="btnContatti" aria-label="Cerca">
            <i class="bi bi-search"></i>
          </button>
        </form>
      </div>
      <section id="sezione" class="contacts-list"></section>
    </aside>

    <section id="sezione2" class="conversation-panel">
      <div id="sezione3" class="messages-panel">
        <div class="empty-state">
          <i class="bi bi-chat-dots"></i>
          <p>Seleziona un contatto per iniziare a conversare.</p>
        </div>

        <form action="" id="formScrivi" name="formScrivi" method="POST" class="message-composer">
          <input type="hidden" id="idDestin" name="idDestin">
          <input type="hidden" id="idContatto" name="idContatto">
          <input type="text" name="messaggio" id="messaggio" placeholder="Scrivi un messaggio">
          <button type="submit" id="invia" name="invia" aria-label="Invia messaggio">
            <i class="bi bi-send"></i>
          </button>
        </form>
      </div>
    </section>
  </main>
</div>
