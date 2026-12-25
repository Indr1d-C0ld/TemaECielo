#!/usr/bin/env bash
#
# Tema e Cielo — tutte le prove, una dopo l'altra, con il totale in fondo.
#
#   bash tests/tutte.sh
#
# Esce con 1 se una prova fallisce, se un file si interrompe a meta', o se un
# file si ferma perche' gli mancano i dati: una prova saltata non e' passata.
#
set -uo pipefail
cd "$(dirname "${BASH_SOURCE[0]}")/.."

passate=0; fallite=0; file=0; guasti=()
for t in tests/test_*.php; do
  file=$((file + 1))
  uscita="$(php "$t" 2>&1)"; esito=$?
  riga="$(grep -oE '[0-9]+ passat[ei], *[0-9]+ fallit[ei]' <<<"${uscita}" | tail -1)"
  if [[ -z "${riga}" ]]; then
    guasti+=("$t: non e' arrivata in fondo"); printf '%s\n' "${uscita}" | tail -20
    continue
  fi
  p="${riga%% *}"; f="$(sed -E 's/.*, *([0-9]+) .*/\1/' <<<"${riga}")"
  passate=$((passate + p)); fallite=$((fallite + f))
  printf '%-42s %4d passate  %d fallite\n' "$t" "$p" "$f"
  if (( esito != 0 || f > 0 )); then
    guasti+=("$t"); grep -E -A1 'NO |ERR|Warning|Fatal' <<<"${uscita}"
  fi
done

printf '\n%d prove passate, %d fallite, in %d file\n' "${passate}" "${fallite}" "${file}"
if (( ${#guasti[@]} > 0 )); then
  printf 'DA GUARDARE: %s\n' "${guasti[@]}" >&2
  exit 1
fi
