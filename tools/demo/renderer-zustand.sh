#!/usr/bin/env bash
# Diagnose des Demo-Hängers T-1 (Paket 8-1): Zustand aller Chromium-Renderer zum Zeitpunkt eines
# Hängers. Je Renderer: Zustand des Haupt-Threads (R = rechnet, S = wartet), verbrauchte CPU-Zeit
# in einer Sekunde, Kernel-Wartestelle und – falls gdb vorhanden – der Aufrufstapel des
# Haupt-Threads. Wird vom Demo-Test mit WM_DEMO_TIMING=1 aufgerufen; nur lokal.
for pid in $(pgrep -f -- '--type=renderer'); do
	[ -r "/proc/$pid/stat" ] || continue
	a=$(awk '{print $14+$15}' "/proc/$pid/stat")
	sleep 1
	b=$(awk '{print $14+$15}' "/proc/$pid/stat" 2>/dev/null) || continue
	state=$(awk '{print $3}' "/proc/$pid/stat")
	wchan=$(cat "/proc/$pid/wchan" 2>/dev/null)
	echo "Renderer $pid: Zustand $state, CPU $((b - a)) Ticks/s, wartet in ${wchan:-?}"
	if [ "$((b - a))" -gt 50 ] || [ "${RENDERER_ALLE:-0}" = 1 ]; then
		if command -v gdb > /dev/null; then
			timeout 60 gdb -q -batch -p "$pid" -ex 'bt 40' 2>/dev/null | grep -E '^#' | sed "s/^/  /"
		fi
	fi
done
