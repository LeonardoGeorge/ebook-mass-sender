// whatsapp-server.js
const { Client, LocalAuth } = require('whatsapp-web.js');
const qrcode = require('qrcode-terminal');
const express = require('express');
const bodyParser = require('body-parser');

const app = express();
app.use(bodyParser.json());

const client = new Client({
    authStrategy: new LocalAuth(),
    puppeteer: {
        headless: true,
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    }
});

client.on('qr', qr => {
    console.log('QR Code recebido, gere o código abaixo:');
    qrcode.generate(qr, { small: true });
});

client.on('authenticated', () => {
    console.log('Autenticado no WhatsApp!');
});

client.on('ready', () => {
    console.log('WhatsApp conectado e pronto!');
});

client.on('disconnected', (reason) => {
    console.log('Cliente desconectado:', reason);
});

// Rota para enviar mensagens
app.post('/send', async (req, res) => {
    const { phones, message } = req.body;

    if (!phones || !message) {
        return res.status(400).json({ error: 'Números e mensagem são obrigatórios' });
    }

    const numbers = Array.isArray(phones) ? phones : phones.split(',').map(num => num.trim());
    const results = [];

    for (const number of numbers) {
        try {
            const formattedNumber = number.includes('@c.us') ? number : `${number}@c.us`;
            await client.sendMessage(formattedNumber, message);
            results.push({ number, status: 'success' });
        } catch (err) {
            results.push({ number, status: 'error', error: err.message });
        }
    }

    res.json({ results });
});

// Inicializa o cliente e o servidor
client.initialize();
app.listen(3000, () => console.log('Servidor WhatsApp rodando na porta 3000'));