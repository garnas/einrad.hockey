import { test, expect, type Browser, type Page } from '@playwright/test';
import { TURNIER_TEAM_NAME, TURNIER_TEAM_PASSWORT, LA_LOGIN, LIGALEITUNG_PASSWORT } from './fixtures/team';

function futureDatum(weeksAhead: number): string {
    const datum = new Date();
    datum.setDate(datum.getDate() + weeksAhead * 7);
    const jahr = datum.getFullYear();
    const monat = String(datum.getMonth() + 1).padStart(2, '0');
    const tag = String(datum.getDate()).padStart(2, '0');
    return `${jahr}-${monat}-${tag}`;
}

/** Legt als Fixture-Team ein Spaßturnier an und gibt dessen ID zurück. */
async function spassturnierAnlegen(browser: Browser): Promise<string> {
    const context = await browser.newContext();
    const page = await context.newPage();

    await page.goto('/teamcenter/tc_login.php');
    await page.locator('#teamname').fill(TURNIER_TEAM_NAME);
    await page.locator('#passwort').fill(TURNIER_TEAM_PASSWORT);
    await page.locator('button[name="login"]').click();
    await expect(page).toHaveURL(/tc_start\.php/);

    await page.goto('/teamcenter/tc_turnier_erstellen.php');
    await page.locator('#datum').fill(futureDatum(4));
    await page.locator('#startzeit').fill('11:00');
    await page.locator('#art_block').selectOption('spass');
    await page.locator('#sofort_oeffnen').selectOption('none');
    await page.locator('#min_teams').selectOption('4');
    await page.locator('#plaetze').selectOption('6');
    await page.locator('#hallenname').fill('Playwright Sporthalle');
    await page.locator('#strasse').fill('Teststraße 1');
    await page.locator('#plz').fill('12345');
    await page.locator('#ort').fill('Teststadt');
    await page.locator('#tname').fill(`Playwright Art-Block ${Date.now()}`);
    await page.locator('#startgebuehr').selectOption('keine');
    await page.locator('#organisator').fill('Playwright Bot');
    await page.locator('#handy').fill('0123456789');
    await page.getByRole('button', { name: 'Turnier eintragen' }).click();

    await expect(page).toHaveURL(/\/liga\/turnier_details\.php\?turnier_id=\d+/);
    const turnierId = new URL(page.url()).searchParams.get('turnier_id')!;
    await context.close();
    return turnierId;
}

async function alsLigaausschussEinloggen(page: Page): Promise<void> {
    await page.goto('/login.php');
    await page.locator('#login').fill(LA_LOGIN);
    await page.locator('#passwort').fill(LIGALEITUNG_PASSWORT);
    await page.locator('button[name="login"]').click();
    await expect(page).toHaveURL(/ligacenter\/lc_start\.php/);
}

test.describe('Ligacenter: Turnierart und -block bearbeiten (lc_turnier_bearbeiten.php)', () => {
    let turnierId: string;

    test.beforeEach(async ({ browser, page }) => {
        turnierId = await spassturnierAnlegen(browser);
        await alsLigaausschussEinloggen(page);
        await page.goto(`/ligacenter/lc_turnier_bearbeiten.php?turnier_id=${turnierId}`);
    });

    test('aktuelle Art und aktueller Block sind vorausgewählt', async ({ page }) => {
        await expect(page.locator('#art')).toHaveValue('spass');
        await expect(page.locator('#block')).toHaveValue('');
        // Die kombinierte Auswahl gibt es im Ligacenter-Bearbeiten nicht mehr
        await expect(page.locator('#art_block')).toHaveCount(0);
    });

    test('Art und Block können geändert werden und bleiben vorausgewählt', async ({ page }) => {
        await page.locator('#art').selectOption('fixed');
        await page.locator('#block').selectOption('CD');
        await page.getByRole('button', { name: 'Turnier bearbeiten' }).click();

        await expect(page).toHaveURL(new RegExp(`/liga/turnier_details\\.php\\?turnier_id=${turnierId}`));
        await expect(page.getByText('Turnierdaten wurden geändert')).toBeVisible();

        await page.goto(`/ligacenter/lc_turnier_bearbeiten.php?turnier_id=${turnierId}`);
        await expect(page.locator('#art')).toHaveValue('fixed');
        await expect(page.locator('#block')).toHaveValue('CD');
    });

    test('ungültige Kombination wird abgelehnt', async ({ page }) => {
        // Blockeigenes Turnier im Block A passt nicht zum Block des Fixture-Teams
        await page.locator('#art').selectOption('I');
        await page.locator('#block').selectOption('A');
        await page.getByRole('button', { name: 'Turnier bearbeiten' }).click();

        await expect(page).toHaveURL(/lc_turnier_bearbeiten\.php/);
        await expect(page.getByText(/passen nicht zusammen/)).toBeVisible();

        await page.goto(`/ligacenter/lc_turnier_bearbeiten.php?turnier_id=${turnierId}`);
        await expect(page.locator('#art')).toHaveValue('spass');
        await expect(page.locator('#block')).toHaveValue('');
    });
});
