# Traduzioni - Pause Sales for WooCommerce

Questa cartella contiene i file di traduzione del plugin.

## File disponibili

- `eraclito-woo-pause-sales.pot` - Template di traduzione (base per nuove traduzioni)
- `eraclito-woo-pause-sales-it_IT.po` - Traduzione italiana

## Come compilare i file .mo

Per compilare i file .mo dai file .po, puoi usare uno dei seguenti metodi:

### Metodo 1: Utilizzare msgfmt (gettext)

```bash
msgfmt -o eraclito-woo-pause-sales-it_IT.mo eraclito-woo-pause-sales-it_IT.po
```

### Metodo 2: Utilizzare Poedit

1. Apri il file .po con Poedit (https://poedit.net/)
2. Salva il file - Poedit compilerà automaticamente il file .mo

### Metodo 3: Loco Translate (Plugin WordPress)

1. Installa il plugin Loco Translate
2. Vai su Loco Translate > Plugin
3. Seleziona "Pause Sales for WooCommerce"
4. Il file .mo verrà compilato automaticamente

## Lingua predefinita

Le stringhe nel codice sono in inglese. La traduzione italiana (it_IT) viene caricata automaticamente quando il sito è in italiano.

## Aggiungere nuove traduzioni

1. Copia il file `.pot` come base
2. Rinominalo secondo il codice locale (es. `eraclito-woo-pause-sales-en_US.po`)
3. Traduci le stringhe
4. Compila il file .mo corrispondente
