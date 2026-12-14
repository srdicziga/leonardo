# Leonardo House (`leonardo-house.com`)

Spletna predstavitev posesti **Leonardo House** v Bužiniji pri Novigradu (React + Vite + Tailwind CSS + PHP/Express sinhronizacija Airbnb koledarja + Google Maps).

Projekt je nastavljen tako, da ob vsakem prenosu (*commit / push*) iz **Google AI Studia** na GitHub:
1. **GitHub Actions** (`.github/workflows/deploy.yml`) samodejno zgradi in posodobi mapo **`dist/`** na GitHubu.
2. **cPanel Git™ Version Control** (`.cpanel.yml`) namesti vsebino `dist/` neposredno v `/home/leonardohouse/public_html/` za glavno domeno **`leonardo-house.com`**.

---

## 1. Commit iz AI Studia na GitHub

1. V Google AI Studiu kliknite **Save / Commit to GitHub** in potisnite projekt v svoj GitHub repozitorij (veja `main`).
2. Na GitHubu odprite zavihek **Actions**: workflow **Build dist & Auto-Refresh cPanel** se bo zagnal samodejno, zgradil aplikacijo in ustvaril/posodobil mapo **`dist/`** v repozitoriju.

*(Opomba: če workflow na GitHubu javi napako pri pushu, v GitHub repozitoriju pod **Settings → Actions → General → Workflow permissions** preverite, da je izbrano **Read and write permissions**.)*

---

## 2. Preverjanje mape na cPanelu (`public_html`)

1. Prijavite se v **cPanel** (`leonardohouse`).
2. Glavna domena **`leonardo-house.com`** privzeto uporablja korensko mapo **`/home/leonardohouse/public_html/`** (ta je že nastavljena v `.cpanel.yml`).
3. Če je bila na glavni domeni prej stara spletna stran (npr. WordPress ali druge stare datoteke v `public_html`), pred prvo namestitvijo naredite varnostno kopijo in počistite stare datoteke v `/home/leonardohouse/public_html/`.
4. V **SSL/TLS Status** preverite, da ima `leonardo-house.com` in `www.leonardo-house.com` veljaven HTTPS certifikat (**Run AutoSSL**).

---

## 3. Povezava cPanel Git™ Version Control

1. V cPanelu odprite **Git™ Version Control → Create** (ali uredite obstoječi repozitorij).
2. Vnesite:
   - **Clone URL**: URL vašega GitHub repozitorija
   - **Repository Path**: `/home/leonardohouse/repositories/leonardo-house` *(ali ime vašega repozitorija)*
   - **Repository Name**: `leonardo-house`
3. Kliknite **Create**.
4. Ob prvi namestitvi kliknite **Manage → Pull or Deploy → Update from Remote** in nato **Deploy HEAD Commit**.

---

## 4. Samodejno osveževanje strani na cPanelu ob vsakem pushu na GitHub

Da se bo stran na `leonardo-house.com` po vsakem commitu v GitHub **samodejno osvežila brez prijave v cPanel**:

1. V **cPanelu** odprite **Security → Manage API Tokens → Create**:
   - Vnesite ime žetona (npr. `github-deploy`) in kliknite **Create**, nato skopirajte ustvarjeni žeton.
2. Na **GitHubu** v vašem repozitoriju odprite **Settings → Secrets and variables → Actions → New repository secret** in dodajte:
   - `CPANEL_HOST`: naslov vašega cPanela brez `https://` in brez vrat (npr. `cpanel.vase-gostovanje.si`)
   - `CPANEL_USER`: `leonardohouse`
   - `CPANEL_API_TOKEN`: skopirani cPanel API žeton
   - *(Opcijsko)* `CPANEL_REPO_ROOT`: polna pot do repozitorija na cPanelu, če ni `/home/leonardohouse/repositories/<ime-repozitorija>`

Od takrat naprej bo vsak commit iz AI Studia na GitHub samodejno zgradil `dist/`, potegnil spremembe v cPanel in zagnal `.cpanel.yml` za osvežitev glavne domene `leonardo-house.com`.
