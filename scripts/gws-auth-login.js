#!/usr/bin/env node
const { spawn } = require('child_process');
const fs = require('fs');
const os = require('os');
const path = require('path');

const configPath = path.join(os.homedir(), '.config', 'gws', 'client_secret.json');
const envClientId = process.env.GOOGLE_WORKSPACE_CLI_CLIENT_ID;
const envClientSecret = process.env.GOOGLE_WORKSPACE_CLI_CLIENT_SECRET;

if (!fs.existsSync(configPath) && !(envClientId && envClientSecret)) {
  console.error('ERROR: No OAuth client configured for gws.');
  console.error('Provide either:');
  console.error(`  1. ${configPath}`);
  console.error('  2. Environment variables GOOGLE_WORKSPACE_CLI_CLIENT_ID and GOOGLE_WORKSPACE_CLI_CLIENT_SECRET');
  process.exit(1);
}

const loginArgs = ['gws', 'auth', 'login', '--readonly', '--services', 'gmail'];
const loginProcess = spawn('npx', loginArgs, { stdio: ['ignore', 'pipe', 'pipe'], shell: true });

let output = '';
let authUrl = null;

const parseUrl = (chunk) => {
  const text = chunk.toString();
  output += text;
  const urlMatch = text.match(/https?:\/\/[^\s"']+/g);
  if (urlMatch) {
    for (const candidate of urlMatch) {
      if (candidate.includes('accounts.google.com') || candidate.includes('localhost') || candidate.includes('oauth')) {
        authUrl = candidate;
        break;
      }
    }
  }
};

loginProcess.stdout.on('data', (chunk) => {
  process.stdout.write(chunk);
  parseUrl(chunk);
  if (authUrl) {
    openWithPlaywright(authUrl);
  }
});

loginProcess.stderr.on('data', (chunk) => {
  process.stderr.write(chunk);
  parseUrl(chunk);
  if (authUrl) {
    openWithPlaywright(authUrl);
  }
});

loginProcess.on('close', (code) => {
  if (!authUrl && code !== 0) {
    console.error('\nERROR: gws auth login failed before a login URL could be extracted.');
    process.exit(code);
  }
});

let opened = false;

function openWithPlaywright(url) {
  if (opened) return;
  opened = true;

  console.log(`\nOpening auth URL with Playwright: ${url}`);
  const playwrightProcess = spawn('npx', ['playwright', 'open', url], { stdio: 'inherit', shell: true });

  playwrightProcess.on('close', (code) => {
    if (code !== 0) {
      console.error(`Playwright failed with exit code ${code}`);
      process.exit(code);
    }
  });
}
