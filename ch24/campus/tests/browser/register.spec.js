const { test, expect } = require('@playwright/test');

test('a student registers and cancels', async ({ page }) => {
  await page.goto('/');
  await page.getByRole('link', { name: 'Annual Day' }).click();
  await page.getByRole('link', { name: 'Log in' }).first().click();

  await page.getByLabel('Email').fill('neha@example.edu');
  await page.getByLabel('Password').fill(process.env.TEST_PASSWORD);
  await page.getByRole('button', { name: 'Log in' }).click();

  await page.getByRole('link', { name: 'Annual Day' }).click();
  await page.getByRole('button', { name: 'Register' }).click();
  await expect(page.getByRole('status')).toHaveText('You are registered for Annual Day.');

  await page.getByRole('row', { name: 'Annual Day' })
    .getByRole('button', { name: 'Cancel' }).click();
  await expect(page.getByRole('status')).toHaveText('The registration is cancelled.');
});
