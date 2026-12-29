const { defineConfig } = require('@playwright/test');

module.exports = defineConfig({
  testDir: 'tests/browser',
  use: { baseURL: process.env.TEST_URL ?? 'http://localhost:8000', channel: 'chrome' },
});
