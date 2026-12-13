import { test, expect, type Page } from '@playwright/test';
import { LIGALEITUNG_PASSWORT, SA_LOGIN, SCHIRI_TEAM_NAME } from './fixtures/team';

const URL = '/schiricenter/sc_schiri_eintragen.php';

async function spielerWaehlen(page: Page, nachname: string): Promise<void> {
    await page.goto(URL);
    const option = page.locator(`#spielerliste option[value*="Playwright-Schiri ${nachname} |"]`);
    await page.locator('#spieler').fill((await option.getAttribute('value'))!);
    await page.getByRole('button', { name: 'Spieler wählen' }).click();
    await expect(page.getByRole('heading', { name: `Playwright-Schiri ${nachname}` })).toBeVisible();
}

async function speichern(page: Page): Promise<void> {
    await page.getByRole('button', { name: 'Speichern' }).click();
    await expect(page.getByText('Schiristatus wurde gespeichert.')).toBeVisible();
}

test('ohne Login wird auf die Login-Seite umgeleitet', async ({ page }) => {
    await page.goto(URL);
    await expect(page).toHaveURL(/login\.php\?redirect/);
});

test.describe('Schiri eintragen (sc_schiri_eintragen.php)', () => {
    test.beforeEach(async ({ page }) => {
        await page.goto('/login.php');
        await page.locator('#login').fill(SA_LOGIN);
        await page.locator('#passwort').fill(LIGALEITUNG_PASSWORT);
        await page.locator('button[name="login"]').click();
        await expect(page).toHaveURL(/sc_start\.php/);
    });

    test('Schiristatus und Junior können gesetzt und entfernt werden', async ({ page }) => {
        await spielerWaehlen(page, 'Status');
        const schiri = page.locator('#schiri');
        const junior = page.locator('#junior');

        await schiri.selectOption({ index: 0 });
        const saison = await schiri.inputValue();
        await junior.check();
        await speichern(page);
        await expect(schiri).toHaveValue(saison);
        await expect(junior).toBeChecked();

        await schiri.selectOption('');
        await junior.uncheck();
        await speichern(page);
        await expect(schiri).toHaveValue('');
        await expect(junior).not.toBeChecked();
    });

    test('abgelaufene Lizenz bleibt beim Speichern erhalten', async ({ page }) => {
        await spielerWaehlen(page, 'Abgelaufen');
        const schiri = page.locator('#schiri');
        const abgelaufen = await schiri.inputValue();
        expect(abgelaufen).not.toBe('');

        await speichern(page);
        await expect(schiri).toHaveValue(abgelaufen);
    });

    test('zweiter Schiri im Team bringt genau einmal ein Schirifreilos', async ({ page }) => {
        const freilos = page.getByText(`${SCHIRI_TEAM_NAME} haben ein Schirifreilos erhalten.`);

        for (const [nachname, anzahl] of [['Eins', 0], ['Zwei', 1]] as const) {
            await spielerWaehlen(page, nachname);
            await page.locator('#schiri').selectOption({ index: 0 });
            await speichern(page);
            await expect(freilos).toHaveCount(anzahl);
        }

        await speichern(page);
        await expect(freilos).toHaveCount(0);
    });

    test('unbekannter Spieler wird gemeldet', async ({ page }) => {
        await page.goto(`${URL}?spieler_id=999999999`);
        await expect(page.getByText('Spieler wurde nicht gefunden')).toBeVisible();
        await expect(page.locator('#schiri')).toHaveCount(0);
    });
});
