/* Certificate design. Only simple CSS (tables, borders, fixed sizes) so it renders the same in the browser and in dompdf. */
.cert { width: 273mm; height: 185mm; margin: 0 auto; background: #ffffff; border: 3mm solid #c1121f; padding: 2mm; font-family: 'DejaVu Serif', Georgia, 'Times New Roman', serif; color: #2b2b33; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
.cert-inner { height: 168mm; border: 0.6mm solid #7f0d17; padding: 5mm 12mm; text-align: center; }
.cert table { border-collapse: collapse; }
.cert-head { width: 100%; }
.cert-head td { vertical-align: middle; }
.cert-logo { height: 20mm; width: 20mm; }
.cert-org { font-size: 18pt; font-weight: bold; color: #7f0d17; letter-spacing: 0.5pt; }
.cert-tagline { font-size: 10pt; color: #6c757d; font-style: italic; }
.cert-title { margin: 2mm 0 0 0; font-size: 28pt; font-weight: bold; color: #c1121f; letter-spacing: 3pt; text-transform: uppercase; }
.cert-subtitle { margin: 1mm 0 0 0; font-size: 12pt; letter-spacing: 2pt; color: #495057; text-transform: uppercase; }
.cert-line { margin: 3mm 0 0 0; font-size: 12pt; color: #495057; }
.cert-name { margin: 1mm auto 0 auto; font-size: 26pt; font-weight: bold; color: #2b2b33; border-bottom: 0.5mm solid #c1121f; display: inline-block; padding: 0 10mm 1mm 10mm; }
.cert-text { margin: 3mm auto 0 auto; width: 205mm; font-size: 11pt; line-height: 1.4; color: #343a40; }
.cert-facts { margin: 4mm auto 0 auto; width: 205mm; }
.cert-facts td { width: 25%; padding: 2mm 3mm; border: 0.3mm solid #e0b4b9; background: #fdecee; }
.cert-facts .k { font-size: 8pt; text-transform: uppercase; letter-spacing: 1pt; color: #7f0d17; }
.cert-facts .v { font-size: 13pt; font-weight: bold; color: #2b2b33; }
.cert-foot { width: 100%; margin-top: 4mm; }
.cert-foot td { vertical-align: bottom; }
.cert-sign-line { border-top: 0.4mm solid #495057; width: 60mm; margin: 0 auto; padding-top: 1mm; font-size: 10pt; color: #495057; }
.cert-small { font-size: 8pt; color: #6c757d; line-height: 1.4; }
.cert-qr { border-collapse: collapse; margin: 0 auto; }
.cert-qr td { padding: 0; font-size: 0; line-height: 0; }
.cert-valid-note { font-size: 8pt; color: #6c757d; margin-top: 1mm; }
.cert-revoked { color: #c1121f; font-weight: bold; font-size: 14pt; margin-top: 2mm; }
