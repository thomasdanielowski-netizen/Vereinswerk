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
	# Aufrufstapel aller Threads (gdb), auch wenn der Renderer nur wartet.
	if command -v gdb > /dev/null; then
		timeout 90 gdb -q -batch -p "$pid" -ex 'thread apply all bt 30' 2>/dev/null |
			grep -E '^(Thread|#)' | sed "s/^/  /"
	fi
done
# Browserprozess (beantwortet synchrone Anfragen des Renderers): Threads mit Stapel.
for pid in $(pgrep -f -- 'chrome-headless-shell|chrome-linux' | while read -r p; do
	grep -qa -- '--type=' "/proc/$p/cmdline" 2>/dev/null || echo "$p"; done); do
	echo "Browser $pid:"
	timeout 90 gdb -q -batch -p "$pid" -ex 'thread apply all bt 20' 2>/dev/null |
		grep -E '^(Thread|#)' | sed "s/^/  /"
done
# GPU-/Viz-Prozess (zeichnet die Bilder; der Renderer wartet beim Darstellen auf ihn).
for pid in $(pgrep -f -- '--type=gpu-process'); do
	a=$(awk '{print $14+$15}' "/proc/$pid/stat")
	sleep 1
	b=$(awk '{print $14+$15}' "/proc/$pid/stat" 2>/dev/null) || continue
	echo "GPU $pid: Zustand $(awk '{print $3}' "/proc/$pid/stat"), CPU $((b - a)) Ticks/s"
	timeout 90 gdb -q -batch -p "$pid" -ex 'thread apply all bt 20' 2>/dev/null |
		grep -E '^(Thread|#)' | sed "s/^/  /"
done
