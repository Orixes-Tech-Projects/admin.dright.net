<style>
.bd-link-page{max-width:960px;margin:16px auto 28px}
.bd-link-hero{padding:18px 20px;border-radius:14px;background:linear-gradient(135deg,#e8f5ee 0%,#fff 55%);border:1px solid #c9dcd1;margin-bottom:16px}
.bd-link-hero h3{margin:0;color:#0f3d2e;font-weight:800}
.bd-link-hero p{margin:6px 0 0;color:#4a6f5f}
.bd-link-grid{display:grid;grid-template-columns:1.35fr 1fr;gap:16px}
.bd-link-card{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:18px}
.bd-link-card h5{margin:0 0 10px;font-weight:700;color:#0f3d2e}
.bd-url-box{display:flex;gap:8px;flex-wrap:wrap}
.bd-url-box input{flex:1 1 220px;min-height:42px}
.bd-qr-frame{
  width:260px;margin:0 auto;padding:16px;
  border:3px solid #0f3d2e;border-radius:16px;
  background:#fff;box-shadow:0 8px 24px rgba(15,61,46,.08);
}
.bd-qr-frame-top{
  text-align:center;font-weight:800;font-size:12px;letter-spacing:.06em;
  text-transform:uppercase;color:#0f3d2e;margin-bottom:10px;
}
.bd-qr-frame-sub{text-align:center;font-size:11px;font-weight:600;color:#4a6f5f;margin:-4px 0 12px}
#bdQr{
  width:200px;height:200px;margin:0 auto;
  display:flex;align-items:center;justify-content:center;
  border:2px solid #d5e5db;border-radius:10px;background:#fff;padding:10px;
}
#bdQr img,#bdQr canvas{max-width:100%;height:auto;display:block}
.bd-qr-frame-foot{
  text-align:center;margin-top:12px;padding-top:10px;border-top:2px solid #e8f0eb;
  font-size:11px;font-weight:700;color:#0f3d2e;line-height:1.45;
}
.bd-note{font-size:13px;color:#64748b;margin-top:10px}
.bd-qr-actions{display:flex;gap:8px;justify-content:center;flex-wrap:wrap;margin-top:12px}
@media(max-width:767px){
  .bd-link-grid{grid-template-columns:1fr}
}
</style>

<div class="bd-link-page">
    <div class="mb-3 d-flex flex-wrap" style="gap:8px">
        <?php if (!empty($can_list)) { ?>
            <a href="<?= $path ?>book-demo" class="btn btn-light btn-sm">&larr; Requests list</a>
        <?php } ?>
    </div>

    <div class="bd-link-hero">
        <h3>Public demo link — open for everyone</h3>
        <p>No login required. No expiry date. Anyone with this link or QR can open the form anytime. All submissions are saved in admin.</p>
    </div>

    <div class="bd-link-grid">
        <div class="bd-link-card">
            <h5>Public URL <span class="badge badge-success" style="font-size:11px;vertical-align:middle">No expiry</span></h5>
            <div class="bd-url-box">
                <input type="text" class="form-control" id="bdPublicUrl" readonly value="<?= esc($public_url ?? '') ?>">
                <button type="button" class="btn btn-success" onclick="CopyBookDemoLink()">Copy</button>
                <a class="btn btn-outline-success" id="bdOpenLink" href="<?= esc($public_url ?? '#') ?>" target="_blank" rel="noopener">Open</a>
            </div>
            <p class="bd-note">This is a fixed permanent link. It has no expiry and cannot be regenerated. Share it with all visitors, WhatsApp, email, or print the QR.</p>
            <div id="bdLinkMsg" class="mt-2" style="font-weight:600"></div>
        </div>

        <div class="bd-link-card text-center">
            <h5>QR code (print ready)</h5>
            <div class="bd-qr-frame">
                <div class="bd-qr-frame-top">D-RIGHT Technologies</div>
                <div class="bd-qr-frame-sub">Book a Demo · GITEX Global 2026</div>
                <div id="bdQr"></div>
                <div class="bd-qr-frame-foot">
                    Hall 44 · Stand H44-B20<br>
                    Ignite Pakistan Pavilion · Dubai
                </div>
            </div>
            <p class="bd-note">Download is QR only with print border and quiet zone (no branding text).</p>
            <div class="bd-qr-actions">
                <button type="button" id="bdQrDownload" class="btn btn-success btn-sm">Download QR</button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden canvas source for high-res QR -->
<div id="bdQrSource" style="position:absolute;left:-9999px;top:0;width:1px;height:1px;overflow:hidden" aria-hidden="true"></div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
var BD_QR_URL = '';

function renderBookDemoQr(url) {
    BD_QR_URL = url || '';
    var box = document.getElementById('bdQr');
    var source = document.getElementById('bdQrSource');
    box.innerHTML = '';
    source.innerHTML = '';
    if (!url) {
        box.textContent = 'No active link';
        return;
    }
    // On-screen preview
    new QRCode(box, {
        text: url,
        width: 180,
        height: 180,
        correctLevel: QRCode.CorrectLevel.H,
        colorDark: '#0f3d2e',
        colorLight: '#ffffff'
    });
    // Source for download
    new QRCode(source, {
        text: url,
        width: 280,
        height: 280,
        correctLevel: QRCode.CorrectLevel.H,
        colorDark: '#0f3d2e',
        colorLight: '#ffffff'
    });
}

function getQrImageEl(container) {
    return container.querySelector('img') || container.querySelector('canvas');
}

function loadQrAsImage(container, done) {
    var el = getQrImageEl(container);
    if (!el) {
        done(null);
        return;
    }
    var img = new Image();
    img.onload = function () { done(img); };
    img.onerror = function () { done(null); };
    if (el.tagName === 'IMG' && el.src) {
        img.src = el.src;
    } else if (el.toDataURL) {
        img.src = el.toDataURL('image/png');
    } else {
        done(null);
    }
}

function buildPrintQrPng(callback) {
    var source = document.getElementById('bdQrSource');
    loadQrAsImage(source, function (qrImg) {
        if (!qrImg) {
            callback(null);
            return;
        }

        // Normal size QR + clear solid borders for print
        var qrSize = 280;
        var pad = 28;      // white quiet zone inside frame
        var frame = 10;    // solid dark outer frame thickness
        var W = qrSize + pad * 2 + frame * 2;
        var H = W;
        var canvas = document.createElement('canvas');
        canvas.width = W;
        canvas.height = H;
        var ctx = canvas.getContext('2d');

        // 1) Solid dark outer frame (filled rect)
        ctx.fillStyle = '#0f3d2e';
        ctx.fillRect(0, 0, W, H);

        // 2) White inner area (creates the border look)
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(frame, frame, W - frame * 2, H - frame * 2);

        // 3) Green inner border line
        ctx.strokeStyle = '#19A463';
        ctx.lineWidth = 3;
        ctx.strokeRect(frame + 6, frame + 6, W - (frame + 6) * 2, H - (frame + 6) * 2);

        // 4) QR in the center
        var qrX = frame + pad;
        var qrY = frame + pad;
        ctx.drawImage(qrImg, qrX, qrY, qrSize, qrSize);

        callback(canvas.toDataURL('image/png'));
    });
}

function downloadPrintQr() {
    var btn = document.getElementById('bdQrDownload');
    btn.disabled = true;
    var oldLabel = btn.textContent;
    btn.textContent = 'Preparing…';
    buildPrintQrPng(function (dataUrl) {
        btn.disabled = false;
        btn.textContent = oldLabel || 'Download QR';
        if (!dataUrl) {
            document.getElementById('bdLinkMsg').textContent = 'Could not build QR. Refresh and try again.';
            return;
        }
        var a = document.createElement('a');
        a.href = dataUrl;
        a.download = 'dright-gitex-demo-qr.png';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    });
}

function CopyBookDemoLink() {
    var input = document.getElementById('bdPublicUrl');
    input.select();
    input.setSelectionRange(0, 99999);
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(input.value);
    } else {
        document.execCommand('copy');
    }
    document.getElementById('bdLinkMsg').textContent = 'Link copied';
}

$(function () {
    renderBookDemoQr(document.getElementById('bdPublicUrl').value);
    document.getElementById('bdQrDownload').addEventListener('click', downloadPrintQr);
});
</script>
