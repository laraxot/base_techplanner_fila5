---
title: "Contratto di framework — i contratti di Notify usano il suffisso Contract"
type: framework-contract
contract: "Modules\\Notify\\Contracts"
module: Notify
status: active
created: 2026-12-26
updated: 2026-12-26
qmd: "Notify contratti suffisso Contract mai Interface allowlist rinomina"
---

# I contratti di Notify usano il suffisso `Contract`

Perché: [ADR Notify 0005](../adr/0005-contracts-use-contract-suffix-not-interface.md) e ADR Xot 0046. Scritto il 2026-12-26
dal test `tests/Unit/Contracts/ContractsUseContractSuffixTest.php`, che portava già il group senza un contratto.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-CONTRACT-NAMING-INV-1 | Ogni interfaccia in `app/Contracts` finisce con `Contract`, mai `Interface`; l'allowlist delle rinomine in sospeso resta l'elenco esatto dei casi reali. | `NOTIFY-CONTRACT-NAMING-INV-1` |
