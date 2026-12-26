# Stickler beheerdershandleiding

Deze handleiding is bedoeld voor medewerkers die Stickler beheren. De stappen volgen wat je in het beheerportaal ziet en zijn geschreven voor dagelijks gebruik, niet voor technische installatie.

## 1. Het Filament-beheerportaal

Open `/admin` en meld je aan met je eigen beheerdersaccount. In het profielmenu kun je de taal kiezen: **English** of **Nederlands**. De menu- en veldnamen kunnen daarom in het Engels of Nederlands verschijnen; waar nuttig noemt deze handleiding beide namen.

Je ziet alleen de onderdelen en acties waarvoor jouw account toegang heeft. Als een menu of knop ontbreekt, vraag dan aan de Stickler-beheerder of je account de juiste rechten heeft. Werk met klantgegevens, bestellingen, toegangsrechten, back-ups en technische controles alleen als dat bij je taak hoort.

### Sidebar: volgorde en onderdelen

De sidebar volgt deze volgorde. Sommige onderdelen zijn ingesprongen onder een ander menu-item; ze zijn geen afzonderlijke hoofdgroepen.

1. **Dashboard** – het startscherm. De getoonde informatie is afhankelijk van de beschikbare dashboardtegels en je toegang.
2. **Messages (Berichten)** – inkomende berichten. Open een bericht om de volledige vraag en eventuele antwoordvelden te zien.
3. **Content management (Contentbeheer)**
   - **Blogposts** – artikelen voor de blog.
   - **Projects (Projecten)** – projectbeschrijvingen.
   - **Pages (Pagina’s)** – pagina’s die als gewone inhoud worden beheerd.
4. **Shop management (Winkelbeheer)**
   - **Orders (Bestellingen)** – bestellingen en de bijbehorende gegevens.
     - **Carts (Winkelmanden)** – winkelmandgegevens, onder Orders.
   - **Products (Producten)** – productbeschrijvingen, prijs, voorraad en varianten.
     - **Variant Option Types** – soorten productopties die bij varianten horen, onder Products.
   De winkelmand en checkout zijn alleen beschikbaar wanneer die functie voor de website is ingeschakeld; de productpagina’s staan daar los van.
5. **Classifications (Classificaties)**
   - **Categories (Categorieën)** – rubrieken die voor specifieke soorten inhoud beschikbaar kunnen worden gemaakt.
   - **Tags** – trefwoorden die aan inhoud of media kunnen worden gekoppeld.
6. **User management (Gebruikersbeheer)**
   - **Users (Gebruikers)** – gebruikersaccounts.
   - **Roles (Rollen)** – bundels van toegangsrechten.
     - **Permissions (Permissies)** – rechten die je vanuit Roles beheert.
7. **File management (Bestandsbeheer)**
   - **Media** – bestaande bestanden en hun gegevens. Nieuwe bestanden upload je doorgaans vanuit het formulier van de inhoud waaraan ze horen.
   - **Backups (Back-ups)** – beschikbare reservekopieën; acties hangen af van je rechten.
8. **Settings (Instellingen)** – algemene contact- en sociale gegevens, voorwaarden en beleid, bedrijfsuren, paginaweergaven, activiteitshistoriek en de status van de website. **Log Viewer** en **Telescope** zijn technische hulpmiddelen; Telescope is alleen beschikbaar buiten de productieomgeving.

![Het bovenste deel van de Stickler-zijbalk met Dashboard, Berichten, Contentbeheer, Winkelbeheer en Classificaties.](admin-manual-assets/sidebar-content-users.png)

*De bovenste menu’s in de Nederlandstalige beheeromgeving.*

![Het middelste deel van de Stickler-zijbalk met Classificaties, Gebruikersbeheer, Bestandsbeheer en Instellingen.](admin-manual-assets/sidebar-users-classifications.png)

*Het middendeel van de sidebar, inclusief Media en Back-ups onder Bestandsbeheer.*

![Het onderste deel van de Stickler-zijbalk met Instellingen en technische links.](admin-manual-assets/sidebar-settings-tools.png)

*Onderaan staan de instellingen en technische links. Telescope is alleen buiten productie beschikbaar.*

De beschikbaarheid van menu’s en knoppen is afhankelijk van je rechten en soms van de omgeving. Instellingenpagina’s vereisen de bijbehorende instellingenrechten. Technische functies zijn niet nodig voor dagelijkse inhoudsaanpassingen; gebruik ze alleen als je daarvoor verantwoordelijk bent.

### Lijsten en formulieren gebruiken

- Gebruik de zoekbalk, sortering en filters die op de lijstpagina staan. Welke opties beschikbaar zijn, verschilt per onderdeel.
- Kies **Create (Aanmaken)** als die knop beschikbaar is om een nieuw item te maken. Open een bestaand item om het te bekijken of te wijzigen.
- Vouw de formuliersecties open om de velden te zien. Verplichte velden herken je aan de markering in het formulier.
- Kies **Save (Opslaan)** of **Save changes (Wijzigingen opslaan)** om je aanpassingen te bewaren. Een melding bevestigt of het opslaan is gelukt.
- Gebruik alleen de acties die je nodig hebt. Sommige lijsten bieden filters voor gepubliceerd, niet gepubliceerd of verwijderd; sommige hebben acties om te publiceren, te depubliceren, te herstellen of te verwijderen. Controleer bij bulkacties eerst welke items zijn geselecteerd.

## 2. Inhoud beheren

### Een blogpost, project, pagina of product maken of aanpassen

De formulieren verschillen per soort item. Blogposts, projecten en pagina’s hebben doorgaans een titel, samenvatting, tekst en mediavelden. Projecten en producten kunnen ook een externe websitelink hebben. Producten hebben daarnaast eigen velden voor prijs, voorraad, korting en varianten.

![Leeg aanmaakformulier voor een blogbericht met titel, samenvatting, teksteditor en omslagafbeelding.](admin-manual-assets/stickler-post-editor.png)

*Een leeg formulier: er zijn geen inhoud of persoonlijke gegevens ingevuld.*

1. Open **Content management** voor een blogpost, project of pagina, of **Shop management → Products** voor een product.
2. Kies **Create** om iets nieuws toe te voegen, of open het bestaande item om het aan te passen.
3. Vul de verplichte **Title (Titel)** en **Summary (Samenvatting)** in. De titel kan maximaal 128 tekens bevatten; de samenvatting maximaal 512 tekens. Voeg de hoofdtekst toe in **Content (Inhoud)** als die voor dit item van toepassing is.
4. Gebruik waar nodig de secties voor de omslagafbeelding en extra afbeeldingen, video’s of documenten. De uploadlimieten staan verderop in deze handleiding.
5. Kies passende categorieën en tags. De categorieën in een formulier zijn beperkt tot de categorieën die voor dat soort item zijn ingesteld. Als je geen geschikte categorie ziet, vraag dan een bevoegde beheerder om er een aan te maken of aan te passen.
6. Vul de overige velden in die bij dit item horen. Bij producten controleer je de prijs inclusief btw, voorraad, eventuele kortingsprijs en productvarianten. Bij projecten en producten kun je, als het veld getoond wordt, ook een externe websitelink en de linktitel invullen.
7. Controleer de sectie **Settings (Instellingen)** als die aanwezig is. Afhankelijk van het item kun je daar onder meer de publicatiedatum, weergavevolgorde of URL-naam aanpassen.
8. Sla op en controleer de gegevens opnieuw. Opslaan alleen maakt het item niet automatisch openbaar; volg daarvoor de publicatiestappen in hoofdstuk 3.

Een nieuw item blijft niet gepubliceerd wanneer je de publicatiedatum leeg laat en de aparte **Publish (Publiceren)**-actie niet gebruikt. Publiceer pas wanneer de tekst, links en bestanden gecontroleerd en goedgekeurd zijn.

### Afbeeldingen, video’s en documenten toevoegen

Open in het formulier de sectie **Images (Afbeeldingen)**, **Videos (Video’s)** of **Documents (Documenten)**. Deze secties kunnen zijn dichtgeklapt. Sleep bestanden naar het uploadvlak of kies **Browse (Bladeren)**. Je kunt meerdere extra afbeeldingen, video’s en documenten toevoegen; de volgorde kan worden aangepast door de bestanden te verslepen.

![Het uploadvak voor een omslagafbeelding in het Stickler-formulier.](admin-manual-assets/empty-image-upload.png)

*Sleep een bestand naar het vak of kies **Browse** om de omslagafbeelding te selecteren.*

| Bestand | Toegestane inhoud | Maximale grootte per bestand |
| --- | --- | --- |
| Cover image (Omslagafbeelding) | Afbeeldingsbestand | 2 MB |
| Extra afbeeldingen | Afbeeldingsbestanden | 2 MB |
| Video’s | MP4-video’s | 50 MB |
| Documenten | PDF-bestanden | 50 MB |

De omslagafbeelding wordt als hoofdafbeelding voor overzichten gebruikt. Het formulier raadt een verhouding van **1:1** of een vergelijkbare liggende afbeelding aan. De beeldeditor kan de afbeelding bijsnijden. Controleer na het uploaden de juiste volgorde en verwijder een verkeerd bestand voordat je opslaat. Gebruik alleen bestanden die bedoeld zijn voor publicatie; plaats geen klant- of andere privégegevens in openbare media.

De **Media**-pagina is bedoeld om bestaande bestanden terug te vinden en hun gegevens of tags te beheren. Het bestand zelf upload je vanuit het formulier van de blogpost, pagina, het project of product waaraan het hoort.

### Categorieën en tags

Kies in een inhoudsformulier alleen categorieën die bij het item passen. Categorieën kunnen worden ingesteld voor pagina’s, blogposts, producten en projecten; de keuzelijst toont de passende categorieën voor het formulier dat je gebruikt.

Een bevoegde medewerker kan onder **Classifications → Categories** een categorie aanmaken. Geef de categorie een duidelijke titel en selecteer voor welke soorten inhoud zij bedoeld is. Een categorietitel mag maximaal 32 tekens bevatten. Gebruik bestaande categorieën waar dat kan, zodat vergelijkbare inhoud bij elkaar blijft.

Tags zijn kortere trefwoorden. Je kunt ze in een inhoudsformulier kiezen of toevoegen via de taginvoer. Beheer bestaande tags via **Classifications → Tags** en controleer eerst of een passende tag al bestaat.

### Shop management

Onder **Shop management** staan bestellingen, winkelmanden, producten en productopties. Een product bevat inhoud en media zoals andere openbare items, plus winkelgegevens. Controleer prijs, voorraad, eventuele korting en varianten zorgvuldig voordat je opslaat. Bestellingen en winkelmanden kunnen klantgegevens bevatten; bekijk ze alleen voor een geldige werktaak.

Winkel- en betaalmogelijkheden zijn afhankelijk van de website-instellingen. De aanwezigheid van Products in het beheerportaal betekent niet dat de winkel voor bezoekers actief is.

### Productvarianten en btw

Maak onder **Products → Variant Option Types** eerst gedeelde optie-types aan, bijvoorbeeld kleur of maat, en voeg de bijbehorende opties toe. Koppel in het productformulier de juiste opties aan elke variant. Een variant kan een eigen SKU, voorraad, prijs en korting hebben; controleer die gegevens per variant voordat je opslaat.

Productprijzen zijn inclusief btw. Bij **Tax rate** kun je voor een product 0%, 6%, 12% of 21% kiezen; laat het veld leeg om het ingestelde standaardtarief te gebruiken (standaard 21%). Een variant erft het btw-tarief van het product tenzij je voor die variant een tarief kiest. Laat een tariefwijziging over aan iemand die verantwoordelijk is voor de fiscale instellingen.

### Bestellingen en betaalstatus

Open **Shop management → Orders** om een bestelling te bekijken. Alleen medewerkers met de juiste bestelrechten mogen statussen wijzigen; volg daarbij de interne werkafspraken. De bestelstatus beschrijft de afhandeling, terwijl de betaalstatus de betaling beschrijft. De ene status bewijst de andere niet.

| Bestelstatus | Betekenis |
| --- | --- |
| `Pending` | De bestelling is ontvangen maar nog niet bevestigd. |
| `Confirmed` | De bestelling is bevestigd; dit zegt op zichzelf niets over verzending. |
| `Processing` | De bestelling wordt voorbereid. |
| `Shipped` | De bestelling is verzonden. |
| `Delivered` | De bestelling is als afgeleverd gemarkeerd. |
| `Cancelled` | De bestelling is geannuleerd. Bij overgang naar deze status herstelt Stickler de voorraad automatisch. |

| Betaalstatus | Betekenis |
| --- | --- |
| `Unpaid` | De betaling is niet als betaald geregistreerd. |
| `Paid` | De betaling is als betaald geregistreerd. |
| `Refunded` | Een terugbetaling is als voltooid geregistreerd. |

De statusvelden in het beheerportaal registreren de status; ze voeren zelf geen betaling of terugbetaling uit. Er is geen terugbetaalactie in het beheerportaal. Controleer een betaling of terugbetaling in Mollie. Als de bestelstatus en betaalstatus niet overeenkomen, of als een klant een terugbetaling vraagt, wijzig dan niet op basis van een vermoeden maar controleer Mollie en overleg met de bevoegde manager.

### Importeren en exporteren

Op de lijstpagina’s van **Pages**, **Blogposts**, **Products**, **Projects** en **Users** staan, als je account ze mag gebruiken, acties om records te importeren en exporteren. **Orders** kunnen worden geëxporteerd maar niet via deze actie worden geïmporteerd. De importactie accepteert CSV en biedt een voorbeeldbestand aan. Gebruik dat bestand, behoud de kopregel en koppel de CSV-kolommen in het importvenster aan de juiste velden.

| Onderdeel | Verplichte velden | Optionele velden |
| --- | --- | --- |
| Pages en Blogposts | `slug`, `title`, `intro` | `content`, `published_at` |
| Projects | `slug`, `title`, `intro` | `content`, `website_title`, `website_url`, `published_at` |
| Products | `slug`, `title`, `intro`, `price`, `stock_quantity` | `content`, `sku`, `discount_price`, `is_discounted`, `website_title`, `website_url`, `order_column`, `published_at` |
| Users | `name`, `email` | `locale` |

De import controleert verplichte waarden en veldformaten. Productprijzen worden in euro’s en inclusief btw opgegeven. `published_at` moet leeg zijn of een geldige datum bevatten; een lege waarde laat het item ongepubliceerd. Media, categorieën, tags, btw-tarieven en productvarianten zijn geen importvelden en moeten zo nodig in het beheerportaal worden ingesteld. De melding na afloop toont het aantal geslaagde en mislukte rijen; bekijk de foutdetails, herstel de brongegevens en importeer mislukte rijen opnieuw.

Exports bevatten de beschikbare gegevens van het gekozen onderdeel. Bestellingsexports bevatten onder meer klantnamen, e-mailadressen, betaalreferenties, adressen en notities; gebruikerexports bevatten namen en e-mailadressen. Behandel deze bestanden als vertrouwelijke persoonsgegevens en deel ze alleen via goedgekeurde kanalen met bevoegde medewerkers.

### Berichten beantwoorden

Open **Messages**, lees het bericht en controleer het e-mailadres. Vul je antwoord in het veld **Reply** in; dit veld laat maximaal 1.000 tekens toe. Sla het record op en kies **Send email (E-mail verzenden)**. Bevestig pas nadat je ontvanger en antwoord opnieuw hebt gecontroleerd. De verzendactie kan alleen verschijnen als je account het bericht mag aanpassen. Een bericht kan daarnaast worden gearchiveerd; archiveren is niet hetzelfde als permanent verwijderen.

## 3. Publiceren en het resultaat controleren

### Een item als concept bewaren

1. Maak het item aan of open het bestaande item.
2. Vul de verplichte velden in en controleer de tekst, categorieën, tags en media.
3. Laat **Published at (Gepubliceerd op)** leeg als het item nog niet gepubliceerd mag worden. Een eventueel als voorbeeld getoonde huidige datum is alleen een placeholder en wordt niet opgeslagen zolang je het veld leeg laat.
4. Kies **Save (Opslaan)**. Gebruik niet de aparte **Publish**-actie.
5. Controleer in de lijst dat het item niet als gepubliceerd wordt aangeduid. De exacte kolommen en filters verschillen per lijst.

### Een item publiceren

1. Open het opgeslagen item en controleer de volledige inhoud, de juiste categorieën en tags, de externe links en de bestanden.
2. Controleer de **Published at**-datum/tijd in **Settings** als die sectie bij dit item beschikbaar is. Je kunt dit veld afzonderlijk aanpassen en opslaan.
3. Kies **Publish (Publiceren)** en bevestig de actie. Deze knop zet **Published at** op het huidige tijdstip; publicatie gebruikt dus niet een datum die je eerder in dat veld hebt ingevuld.
4. Na het publiceren kan **View (Bekijken)** beschikbaar zijn. Open die link en controleer de pagina zoals een bezoeker die ziet: titel, samenvatting, tekst, afbeeldingen, video’s, downloads, prijs en links.
5. Als de wijziging niet zichtbaar is, vernieuw de openbare pagina en controleer de publicatiestatus en datum in het record. Maak niet meteen een tweede kopie aan; vraag de Stickler-beheerder om hulp als het verschil blijft bestaan.

Een zelf ingevulde datum/tijd en de **Publish**-actie zijn dus twee verschillende handelingen: **Publish** vervangt de datum door het huidige tijdstip. Gebruik geen toekomstige publicatie als automatische planning tenzij de Stickler-beheerder heeft bevestigd hoe die voor jouw inhoud werkt.

### Een gepubliceerd item aanpassen of depubliceren

- Bewerk het bestaande item, sla de wijzigingen op en controleer de openbare pagina opnieuw.
- Kies **Unpublish (Depubliceren)** en bevestig om de publicatiedatum te wissen. Het item blijft in het beheerportaal staan en kan later opnieuw worden gepubliceerd.
- Alleen berichten bieden een archiefactie in hun bewerkingsscherm. Archiveren haalt een bericht uit het actieve werkoverzicht; het is geen manier om openbare inhoud te depubliceren.
- Verwijderen, herstellen en bulkacties zijn alleen beschikbaar voor bepaalde onderdelen en accounts. Controleer de selectie zorgvuldig; permanent verwijderen kan niet ongedaan worden gemaakt.

![De actieknop om een gepubliceerd blogbericht te depubliceren.](admin-manual-assets/publishing-controls.png)

*Bij een gepubliceerd blogbericht verschijnt de actie **Depubliceer Blogbericht**.*

---

## 4. Openbare pagina’s en waar je de inhoud beheert

De openbare website toont gepubliceerde blogposts, projecten, pagina’s en producten. Een onderdeel in Filament is niet automatisch een openbare pagina: het moet gepubliceerd zijn en de betreffende pagina moet bestaan. Gebruik **View (Bekijken)** als die knop beschikbaar is, of open de pagina op de website.

Welke onderdelen beschikbaar zijn, hangt ook af van sitebrede feature-instellingen die een technisch beheerder beheert; 
dit staat los van je persoonlijke rechten. 
Blogposts, projecten, pagina’s, shopbeheer, openingstijden en contactberichten kunnen worden uitgeschakeld. 
Als contentbeheer voor blogposts, projecten of pagina’s is uitgeschakeld, is ook de bijbehorende openbare sectie niet beschikbaar. 
Shopbeheer in Filament staat los van de openbare winkelwagen en checkout. Vraag de technisch beheerder als een onderdeel ontbreekt.

| Openbare pagina | Wat bezoekers zien | Waar je de inhoud beheert |
| --- | --- | --- |
| Startpagina (`/`) | Een overzicht met links naar de beschikbare blogposts, projecten, pagina’s, producten, contact en de brandbook. De link naar de winkelmand of het account verschijnt alleen als die functie is ingeschakeld. | De startpagina is een navigatieoverzicht; er is geen aparte startpagina-editor in Filament. De kaarten leiden naar de bijbehorende gepubliceerde inhoud. |
| Blogposts (`/posts`, `/posts/{blogpost}`) | Een overzicht en afzonderlijke pagina’s voor gepubliceerde blogposts. | **Content management → Blogposts**. |
| Projecten (`/projects`, `/projects/{project}`) | Een overzicht en afzonderlijke projectpagina’s. | **Content management → Projects**. |
| Pagina’s (`/pages`, `/{paginanaam}`) | Een overzicht en afzonderlijke gewone inhoudspagina’s. De URL van een detailpagina gebruikt de paginanaam. | **Content management → Pages**. |
| Producten (`/products`, `/products/{product}`) | Een productoverzicht en productpagina’s met productinformatie. | **Shop management → Products**. De productpagina’s bestaan ook los van winkelmand en checkout; aankoopopties hangen af van de ingeschakelde winkelfunctie. |
| Contact (`/contact`) | Contactgegevens, openingstijden wanneer ingeschakeld en een formulier wanneer contactberichten zijn ingeschakeld. | Contactgegevens en sociale links staan in **Settings → General settings**. Openingstijden staan in **Settings → Business hours** als `ST_ENABLE_OPENING_HOURS` is ingeschakeld. Berichten verschijnen bij **Messages** als `ST_ENABLE_CONTACT_MESSAGES` is ingeschakeld; contactgegevens blijven beschikbaar wanneer berichten zijn uitgeschakeld. |
| Voorwaarden (`/algemene-voorwaarden`), privacy (`/privacy-policy`) en cookies (`/cookie-policy`) | De bijbehorende juridische tekst. | **Settings → Terms and policies**. Elke tekst heeft een eigen veld. |
| Brandbook (`/brandbook`) | De stijlgids van Stickler; toegang vereist de permissie `access brandbook`. | Er is geen bijbehorende inhoudsresource in Filament; deze pagina wordt niet vanuit het CMS bewerkt. |
| Winkelmand en afrekenen (`/cart`, `/checkout`) | De winkelmand, checkout en orderbevestiging. | Deze pagina’s zijn alleen beschikbaar wanneer de winkelfunctie voor de website is ingeschakeld. Producten beheer je in **Shop management → Products**. |

De overzichten tonen gepubliceerde inhoud en kunnen de ingestelde weergavevolgorde gebruiken. Als een item ontbreekt, controleer dan eerst of het gepubliceerd is en of de openbare route bij het juiste soort inhoud hoort. Maak niet meteen een tweede item aan.

### Contactgegevens en juridische pagina’s controleren

Open na een wijziging in **General settings** de openbare contactpagina. Controleer naam, adres, telefoonnummer, e-mailadres, bedrijfsgegevens en sociale links. Controleer bij openingstijden ook de dag, tijdzone en eventuele uitzonderingen.

Wijzigingen in **Terms and policies** verschijnen op de bijbehorende openbare juridische pagina’s. Laat juridische tekst controleren door de daarvoor verantwoordelijke persoon en open na het opslaan alle pagina’s die zijn aangepast.

## 5. De klantenomgeving

De klantenomgeving is alleen beschikbaar als openbare aanmelding is ingeschakeld. Een klant kan zich aanmelden of inloggen via de accountpagina’s. Een bevestigd e-mailadres is nodig om de afgeschermde accountpagina’s te openen. De accountomgeving is geen onderdeel van het Filament-beheerportaal.

### Aanmelden en inloggen

Klanten kunnen, wanneer de functie beschikbaar is, een account registreren, inloggen, een vergeten wachtwoord opnieuw instellen en een bevestigingsmail voor hun e-mailadres aanvragen. Als een klant niet kan inloggen, laat die dan eerst de aanwijzingen op de aanmeld- of wachtwoordpagina volgen. Verander niet zelf het wachtwoord van een klant zonder een geldige beheertaak.

### Dashboard en profiel

Het accountdashboard toont de naam en het e-mailadres van de klant en een link om het profiel te bewerken. Als de winkel is ingeschakeld, toont het dashboard maximaal de twee recentste bestellingen. Wanneer er nog geen bestelling is, kan het dashboard een link naar de winkelmand of de productlijst tonen.

Op de profielpagina kan de klant de naam en het e-mailadres wijzigen en een nieuw wachtwoord instellen. Voor een wachtwoordwijziging zijn het huidige wachtwoord, een nieuw wachtwoord en de bevestiging daarvan nodig. Na een e-mailwijziging moet het nieuwe adres opnieuw worden bevestigd.

De profielpagina biedt ook **Delete Account (Account verwijderen)**. De pagina waarschuwt dat de gegevens permanent worden verwijderd en vraagt om het wachtwoord ter bevestiging. Deze handeling is niet bedoeld als gewone uitlogactie; de klant moet de gevolgen begrijpen voordat die bevestigt.

### Bestellingen (alleen met de winkelfunctie)

Wanneer de winkel is ingeschakeld, kan een ingelogde klant via de bestellijst eerdere bestellingen openen. De detailpagina toont onder meer het bestelnummer, de status, betaalstatus, producten, bedragen en eventuele bezorg- en factuurgegevens. Een onbetaalde bestelling kan een knop **Pay now (Nu betalen)** tonen; de klant kan de orderdetails ook afdrukken.

De klant ziet alleen de eigen bestellingen. Als de bestelgeschiedenis ontbreekt, controleer dan eerst of de winkelfunctie actief is en of de klant is ingelogd met het juiste account.

## 6. Overige beheertaken

### Je beheerdersprofiel en taal

Open het profielmenu rechtsboven in Filament en kies **Edit profile (Profiel bewerken)**. Hier kun je, afhankelijk van je rechten, je naam, e-mailadres, profielfoto, voorkeurstaal en wachtwoord aanpassen. De gekozen taal kan de menu- en veldnamen veranderen; deze handleiding noemt daarom waar nuttig zowel de Engelse als Nederlandse naam.

### Gebruikers, rollen en permissies

Een gebruiker is een account; een rol bepaalt welke delen van het beheerportaal die gebruiker mag gebruiken. In een gebruikersrecord kun je de toegewezen rol zien of aanpassen als je daarvoor de permissie hebt. Open een rol om in **Permissions (Permissies)** de bijbehorende rechten te bekijken. De rechtenlijst kan worden doorzocht; meerdere rechten kunnen tegelijk worden aangevinkt.

Verander rollen of permissies alleen als je daarvoor verantwoordelijk bent. Een te ruime rol kan toegang geven tot klantgegevens, bestellingen, instellingen of technische hulpmiddelen. Behoud altijd minstens één bevoegde beheerder; het formulier voorkomt dat de laatste beheerder zijn of haar beheerdersrol kwijtraakt.

### Openingstijden

Wanneer `ST_ENABLE_OPENING_HOURS` is ingeschakeld, beheert de pagina **Settings → Business hours** de gewone openingstijden per weekdag, afwijkende openingsuren of sluitingsdagen, jaarlijkse uitzonderingen en vakantieperiodes. Controleer bij een wijziging ook de gekozen tijdzone. Sla de aanpassing op en controleer daarna de openingstijden en uitzonderingen op **Contact** op de openbare website. Als de instelling uitstaat, is deze beheerpagina niet beschikbaar en worden openingstijden niet op de openbare contactpagina getoond.

### Paginaweergaven en activiteit

**Page views** groepeert bezoekinformatie per paginapad. Je ziet onder meer het aantal weergaven, unieke bezoekers en de laatste bezoekdatum; je kunt zoeken op pad en een datumbereik filteren. Dit overzicht toont totalen per pagina en is geen lijst met klantaccounts.

**Activities** toont geregistreerde acties, het soort record waarop de actie betrekking had, de uitvoerder en het tijdstip. Gebruik de filters voor recordsoort of actie en open een regel voor meer details. Activiteitsgegevens kunnen informatie over gebruikers of wijzigingen bevatten; deel ze alleen met bevoegde medewerkers.

### Back-ups en statuscontroles

**Backups** staat onder **File management**. De pagina toont de status van de back-upbestemmingen en de beschikbare bestanden. Afhankelijk van je permissies kun je een back-up laten maken, downloaden of verwijderen. Een melding na het starten betekent dat de back-upopdracht in de wachtrij staat; het is geen bevestiging dat je het bestand al kunt downloaden. Back-ups kunnen vertrouwelijke gegevens bevatten: maak, download of verwijder ze alleen wanneer dat bij je verantwoordelijkheid hoort.

**Website health status** staat onder **Settings** en toont de uitkomsten van technische controles. De pagina bevat ook acties voor cache- en statuscontroles. Gebruik die acties alleen op verzoek van de technische beheerder; een waarschuwing is niet automatisch een opdracht om instellingen te wijzigen.

**Log Viewer** en **Telescope** zijn technische hulpmiddelen, geen dagelijkse contentfuncties. Telescope is alleen beschikbaar buiten de productieomgeving. Logs en controles kunnen vertrouwelijke informatie tonen; open of deel die alleen wanneer je daar toestemming voor hebt.

# Stickler Administrator Manual

This guide is for staff who manage Stickler. It follows the screens and actions available in the admin panel and is written for everyday use, not for software installation or development.

The screenshots in this edition show the Dutch-language panel. You can switch the panel to **English** from your profile menu; some labels will then appear in English.

## 1. The Filament admin panel

Open `/admin` and sign in with your own administrator account. Use the profile menu to choose **English** or **Nederlands**. Menu and field names change with the selected language; this guide gives both labels where useful.

You only see the sections and actions your account is allowed to use. If a menu or button is missing, ask the Stickler administrator to check your access. Work with customer details, orders, permissions, backups, and technical checks only when they are part of your role.

### Sidebar: sections and order

The sidebar follows this order. Some entries are nested under another item rather than shown as separate main groups.

1. **Dashboard** — the starting screen. Its information depends on the available dashboard cards and your access.
2. **Messages** — incoming messages. Open one to read the full enquiry and see any reply fields.
3. **Content management**
   - **Blogposts** — articles for the blog.
   - **Projects** — project descriptions.
   - **Pages** — ordinary pages managed as content.
4. **Shop management**
   - **Orders** — orders and their details.
     - **Carts** — shopping-cart records, under Orders.
   - **Products** — product descriptions, prices, stock, and variants.
     - **Variant Option Types** — product option types used by variants, under Products.
   Shopping-cart and checkout pages are available only when that feature is enabled for the website. Product pages are separate from that setting.
5. **Classifications**
   - **Categories** — categories that can be enabled for particular kinds of content.
   - **Tags** — keywords that can be attached to content or media.
6. **User management**
   - **Users** — user accounts.
   - **Roles** — groups of access rights.
     - **Permissions** — the rights managed from Roles.
7. **File management**
   - **Media** — existing files and their details. New files are usually uploaded from the form for the content they belong to.
   - **Backups** — available backups; actions depend on your permissions.
8. **Settings** — general contact and social details, terms and policies, business hours, page views, activity history, and website status. **Log Viewer** and **Telescope** are technical tools; Telescope is available only outside production.

![Top of the Stickler sidebar, showing Dashboard, Messages, Content management, Shop management, and Classifications.](admin-manual-assets/sidebar-content-users.png)

*The upper groups in the Dutch-language admin panel.*

![Middle of the Stickler sidebar, showing Classifications, User management, File management, and Settings.](admin-manual-assets/sidebar-users-classifications.png)

*The middle of the sidebar, including Media and Backups under File management.*

![Bottom of the Stickler sidebar, showing Settings and technical links.](admin-manual-assets/sidebar-settings-tools.png)

*Settings and technical links appear at the bottom. Telescope is available only outside production.*

Menus and buttons depend on your permissions and sometimes on the environment. Settings pages require the corresponding settings permission. Technical tools are not needed for everyday content changes; use them only if you are responsible for them.

### Using lists and forms

- Use the search, sorting, and filters available on each list. The options vary by section.
- Choose **Create** when available to add an item, or open an existing item to view or edit it.
- Expand form sections to see their fields. Required fields are marked in the form.
- Choose **Save** or **Save changes** to keep your edits. A notification confirms whether saving succeeded.
- Use only the actions you need. Some lists offer filters for published, unpublished, or deleted items; some provide actions to publish, unpublish, restore, or delete. Check the selected records before using a bulk action.

## 2. Managing content

### Creating or editing a blogpost, project, page, or product

Forms vary by item type. Blogposts, projects, and pages generally have a title, summary, text, and media fields. Projects and products may also have an external website link. Products have additional fields for price, stock, discounts, and variants.

![The blank blogpost creation form, with title, summary, text editor, and cover image field.](admin-manual-assets/stickler-post-editor.png)

*A blank form with no content or personal details entered.*

1. Open **Content management** for a blogpost, project, or page, or **Shop management → Products** for a product.
2. Choose **Create** to add an item, or open an existing item to edit it.
3. Fill in the required **Title** and **Summary**. A title can contain up to 128 characters and a summary up to 512 characters. Add the main text in **Content** when that item uses it.
4. Use the cover image and extra image, video, or document sections as needed. Upload limits are listed below.
5. Choose suitable categories and tags. A form only offers categories enabled for that kind of item. If the right category is missing, ask an authorized administrator to add or update one.
6. Complete the other fields for the item. For products, check the price including VAT, stock, any sale price, and variants. Projects and products may also have an external website link and link title when those fields are shown.
7. Check the **Settings** section if it is available. Depending on the item, it may include the publication date, display order, or URL slug.
8. Save and review the details. Saving alone does not make an item public; follow the publishing steps in section 3.

A new item remains unpublished when its publication date is left empty and you do not use the separate **Publish** action. Publish only after the text, links, and files have been checked and approved.

### Adding images, videos, and documents

In the form, open **Images**, **Videos**, or **Documents**. These sections may be collapsed. Drag files into the upload area or choose **Browse**. You can add multiple extra images, videos, and documents; drag files to change their order.

![The cover-image upload area in a Stickler form.](admin-manual-assets/empty-image-upload.png)

*Drop a file into the area or choose **Browse** to select a cover image.*

| File | Accepted content | Maximum size per file |
| --- | --- | --- |
| Cover image | Image file | 2 MB |
| Extra images | Image files | 2 MB |
| Videos | MP4 videos | 50 MB |
| Documents | PDF files | 50 MB |

The cover image is used as the main image on overview pages. The form recommends a **1:1** aspect ratio or a similar landscape image. The image editor can crop the image. After uploading, check the order and remove any incorrect file before saving. Use only files intended for publication; do not put customer or other private information in public media.

The **Media** page helps you find existing files and manage their details or tags. Upload a file from the form for the blogpost, page, project, or product it belongs to.

### Categories and tags

Choose only categories that fit the item. Categories can be configured for pages, blogposts, products, and projects; each form shows the categories applicable to that item type.

An authorized staff member can add a category under **Classifications → Categories**. Give it a clear title and select the kinds of content it is for. A category title can contain up to 32 characters. Reuse an existing category when possible so similar content stays together.

Tags are shorter keywords. Choose them in a content form or add them in the tag field. Manage existing tags under **Classifications → Tags** and check whether a suitable tag already exists before adding another.

### Shop management

**Shop management** contains orders, carts, products, and product options. A product has content and media like other public items, plus shop details. Check the price, stock, any discount, and variants carefully before saving. Orders and carts may contain customer details; open them only for a valid work task.

Shopping and payment options depend on the website settings. Seeing **Products** in the admin panel does not mean shopping is enabled for visitors.

### Product variants and VAT

Under **Products → Variant Option Types**, create shared option types such as colour or size and add their options. In the product form, assign the appropriate options to each variant. A variant can have its own SKU, stock, price, and discount; check those details for every variant before saving.

Product prices include VAT. For **Tax rate**, choose 0%, 6%, 12%, or 21% for a product, or leave it empty to use the configured default rate (21% by default). A variant inherits the product’s tax rate unless you choose a rate for that variant. Leave tax-rate changes to someone responsible for tax settings.

### Orders and payment status

Open **Shop management → Orders** to review an order. Only staff with the relevant order permissions should change statuses; follow your organization’s procedures. Order status describes fulfillment, while payment status describes payment. One status does not prove the other.

| Order status | Meaning |
| --- | --- |
| `Pending` | The order has been received but not yet confirmed. |
| `Confirmed` | The order is confirmed; this does not by itself mean it has shipped. |
| `Processing` | The order is being prepared. |
| `Shipped` | The order has been shipped. |
| `Delivered` | The order has been marked as delivered. |
| `Cancelled` | The order is cancelled. When it changes to this status, Stickler automatically restores stock. |

| Payment status | Meaning |
| --- | --- |
| `Unpaid` | The payment is not recorded as paid. |
| `Paid` | The payment is recorded as paid. |
| `Refunded` | A refund is recorded as completed. |

The status fields record status; they do not initiate a payment or refund. There is no refund action in the admin panel. Verify payments and refunds in Mollie. If the order and payment statuses disagree, or a customer requests a refund, do not guess or change the status based on an assumption: check Mollie and consult an authorized manager.

### Importing and exporting

The list pages for **Pages**, **Blogposts**, **Products**, **Projects**, and **Users** have import and export actions when your account is allowed to use them. **Orders** can be exported but cannot be imported through this action. The import action accepts CSV and offers an example file. Start with that file, keep its header row, and map the CSV columns to the correct fields in the import dialog.

| Section | Required fields | Optional fields |
| --- | --- | --- |
| Pages and Blogposts | `slug`, `title`, `intro` | `content`, `published_at` |
| Projects | `slug`, `title`, `intro` | `content`, `website_title`, `website_url`, `published_at` |
| Products | `slug`, `title`, `intro`, `price`, `stock_quantity` | `content`, `sku`, `discount_price`, `is_discounted`, `website_title`, `website_url`, `order_column`, `published_at` |
| Users | `name`, `email` | `locale` |

Imports validate required values and field formats. Product prices are entered in euros and include VAT. `published_at` must be empty or a valid date; leaving it empty keeps the item unpublished. Media, categories, tags, tax rates, and product variants are not import fields and must be set in the admin panel if needed. The completion notice reports successful and failed row counts; review the failure details, correct the source data, and retry failed rows.

Exports contain the available data for the selected section. Order exports include customer names, email addresses, payment references, addresses, and notes; user exports include names and email addresses. Treat these files as confidential personal data and share them only with authorized staff through approved channels.

### Replying to messages

Open **Messages**, read the enquiry, and check the email address. Enter your reply in **Reply**; this field allows up to 1,000 characters. Save the record and choose **Send email**. Before confirming, check the recipient and your reply again. The send action may appear only if your account can edit the message. A message can also be archived; archiving is not the same as permanently deleting it.

## 3. Publishing and checking the result

### Keeping an item as a draft

1. Create an item or open an existing one.
2. Fill in the required fields and check the text, categories, tags, and media.
3. Leave **Published at** empty if the item must not be public yet. A current date shown as an example is only a placeholder and is not saved while the field is empty.
4. Choose **Save**. Do not use the separate **Publish** action.
5. Check the list to make sure the item is not marked as published. The exact columns and filters vary by list.

### Publishing an item

1. Open the saved item and check the full content, categories, tags, external links, and files.
2. Check the **Published at** date and time in **Settings** if that section is available for the item. You can edit and save this field separately.
3. Choose **Publish** and confirm. This action sets **Published at** to the current time; it does not use a date you previously entered in that field.
4. After publishing, **View** may be available. Open it and check the page as a visitor would see it: title, summary, text, images, videos, downloads, price, and links.
5. If the change is not visible, refresh the public page and check the publication status and date in the record. Do not immediately create a duplicate; ask the Stickler administrator for help if the difference remains.

An entered date and time and the **Publish** action are separate. **Publish** replaces the date with the current time. Do not rely on a future date as automatic scheduling unless the Stickler administrator has confirmed how that works for your content.

### Editing or unpublishing a published item

- Edit the existing item, save your changes, and check the public page again.
- Choose **Unpublish** and confirm to clear the publication date. The item stays in the admin panel and can be published again later.
- Only messages have an archive action in their edit screen. Archiving removes a message from the active work list; it does not unpublish public content.
- Delete, restore, and bulk actions are available only for certain sections and accounts. Check your selection carefully; permanent deletion cannot be undone.

![The action button for unpublishing a published blogpost.](admin-manual-assets/publishing-controls.png)

*A published blogpost displays the **Depubliceer Blogbericht** action in the Dutch interface.*

## 4. Public pages and where to manage their content

The public website displays published blogposts, projects, pages, and products. An item in Filament is not automatically a public page: it must be published, and the matching public page must exist. Use **View** when available, or open the page on the website.

Availability also depends on site-wide feature settings managed by a technical administrator; these are separate from your personal permissions. Blogposts, projects, pages, shop management, business hours, and contact messages can be disabled. When blogpost, project, or page management is disabled, its corresponding public section is unavailable too. Filament shop management is separate from the public cart and checkout. Ask the technical administrator if a section is missing.

| Public page | What visitors see | Where to manage the content |
| --- | --- | --- |
| Home page (`/`) | A set of links to available blogposts, projects, pages, products, contact, and the brandbook. A link to the cart or account appears only when that feature is enabled. | The home page is a navigation overview; there is no separate home-page editor in Filament. Its cards lead to the corresponding published content. |
| Blogposts (`/posts`, `/posts/{blogpost}`) | An overview and individual pages for published blogposts. | **Content management → Blogposts**. |
| Projects (`/projects`, `/projects/{project}`) | An overview and individual project pages. | **Content management → Projects**. |
| Pages (`/pages`, `/{page slug}`) | An overview and individual ordinary content pages. A detail-page URL uses the page slug. | **Content management → Pages**. |
| Products (`/products`, `/products/{product}`) | A product overview and product pages with product information. | **Shop management → Products**. Product pages exist independently of cart and checkout; purchase options depend on whether shopping is enabled. |
| Contact (`/contact`) | Contact details, business hours when enabled, and a form when contact messages are enabled. | Contact details and social links are in **Settings → General settings**. Business hours are in **Settings → Business hours** when `ST_ENABLE_OPENING_HOURS` is enabled. Submissions appear in **Messages** when `ST_ENABLE_CONTACT_MESSAGES` is enabled; contact details remain available when messages are disabled. |
| Terms (`/algemene-voorwaarden`), privacy (`/privacy-policy`), and cookies (`/cookie-policy`) | The corresponding legal text. | **Settings → Terms and policies**. Each text has its own field. |
| Brandbook (`/brandbook`) | Stickler’s style guide; access requires the `access brandbook` permission. | There is no matching content resource in Filament; this page is not edited through the CMS. |
| Cart and checkout (`/cart`, `/checkout`) | The shopping cart, checkout, and order confirmation. | These pages are available only when shopping is enabled for the website. Manage products under **Shop management → Products**. |

Overview pages show published content and may use the configured display order. If an item is missing, first check whether it is published and whether you are looking at the correct type of public page. Do not immediately create a duplicate.

### Checking contact details and legal pages

After changing **General settings**, open the public contact page. Check the name, address, phone number, email address, business details, and social links. For business hours, also check the day, time zone, and any exceptions.

Changes in **Terms and policies** appear on the corresponding public legal pages. Ask the responsible person to review legal text, and open every page you changed after saving.

## 5. Customer account pages

Customer accounts are available only when public registration is enabled. Customers can register or sign in through the account pages. They need a verified email address to open protected account pages. The account area is separate from the Filament admin panel.

### Registering and signing in

When the feature is available, customers can register, sign in, reset a forgotten password, and request another email verification message. If a customer cannot sign in, ask them to follow the instructions on the registration or password page first. Do not change a customer’s password unless that is part of an authorized task.

### Dashboard and profile

The account dashboard shows the customer’s name and email address and a link to edit their profile. If shopping is enabled, the dashboard shows up to the two most recent orders. When there are no orders, it may show a link to the cart or product list.

On the profile page, the customer can change their name and email address and set a new password. A password change requires the current password, a new password, and confirmation. After an email address is changed, the new address must be verified again.

The profile page also offers **Delete Account**. The page warns that the data will be permanently deleted and asks for the password as confirmation. This is not a normal way to sign out; the customer should understand the consequences before confirming.

### Orders (only when shopping is enabled)

When shopping is enabled, a signed-in customer can open previous orders from the order list. The detail page shows information such as the order number, status, payment status, products, totals, and any delivery or billing details. An unpaid order may show a **Pay now** button; customers can also print the order details.

Customers can see only their own orders. If order history is missing, first check whether shopping is enabled and whether the customer is signed in to the correct account.

## 6. Other administrative tasks

### Your admin profile and language

Open the profile menu in the top-right of Filament and choose **Edit profile**. Depending on your access, you can change your name, email address, profile photo, preferred language, and password. The selected language can change menu and field names; this guide gives both English and Dutch labels where useful.

### Users, roles, and permissions

A user is an account; a role determines which parts of the admin panel that user can access. In a user record, you can view or change the assigned role if you have permission. Open a role to review its rights under **Permissions**. You can search the rights list and select several permissions at once.

Change roles or permissions only if you are responsible for access. A role that is too broad can expose customer details, orders, settings, or technical tools. Keep at least one authorized administrator; the form prevents the last administrator from losing their admin role.

### Business hours

When `ST_ENABLE_OPENING_HOURS` is enabled, the **Settings → Business hours** page manages regular hours for each weekday, changed opening hours or closure days, annual exceptions, and holiday periods. Check the selected time zone when making a change. Save the update, then check the hours and exceptions on the public **Contact** page. When the setting is off, this admin page is unavailable and opening hours are hidden from the public contact page.

### Page views and activity

**Page views** groups visit information by page path. It shows details such as views, unique visitors, and the most recent visit; you can search by path and filter by date range. This page shows totals per page, not a list of customer accounts.

**Activity history** shows recorded actions, the type of record involved, who performed the action, and when. Use the filters for record type or action and open a row for more detail. Activity records may contain user or change information; share them only with authorized staff.

### Backups and health checks

**Backups** is under **File management**. The page shows the status of backup destinations and the available files. Depending on your permissions, you may be able to start, download, or delete a backup. A notification after starting a backup means the job is queued; it does not confirm that the file is ready to download. Backups may contain confidential information, so create, download, or delete them only when it is part of your responsibility.

**Website health status** is under **Settings** and shows the results of technical checks. The page also has actions for cache and status checks. Use these actions only when asked by the technical administrator; a warning is not automatically an instruction to change settings.

**Log Viewer** and **Telescope** are technical tools, not everyday content features. Telescope is available only outside production. Logs and checks can show confidential information; open or share them only when authorized.
