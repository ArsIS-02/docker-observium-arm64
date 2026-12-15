
// Автообнаружение устройств лаборатории
$config['autodiscovery']['xdp'] = TRUE;
$config['autodiscovery']['ip_nets'] = [ "192.168.1.0/24", "172.16.6.0/24" ];
$config['autodiscovery']['require_hostname'] = FALSE;

// === Оптимизация поллинга для слабого железа (N150), 15.12.2026 ===
// В лаборатории 15 устройств: linux/macos/windows/keenetic.
// Отключаем poller-модули для техники, которой в лаборатории нет.
$config['poller_modules']['ipmi'] = 0;
$config['poller_modules']['bgp-peers'] = 0;
$config['poller_modules']['vrf'] = 0;
$config['poller_modules']['junose-atm-vp'] = 0;
$config['poller_modules']['printersupplies'] = 0;
$config['poller_modules']['p2p-radios'] = 0;
$config['poller_modules']['ospf'] = 0;
$config['poller_modules']['cisco-ipsec-flow-monitor'] = 0;
$config['poller_modules']['cisco-remote-access-monitor'] = 0;
$config['poller_modules']['cisco-cef'] = 0;
$config['poller_modules']['sla'] = 0;
$config['poller_modules']['pseudowires'] = 0;
$config['poller_modules']['bfd'] = 0;
$config['poller_modules']['mac-accounting'] = 0;
$config['poller_modules']['arista-software-ip-forwarding'] = 0;
$config['poller_modules']['cipsec-tunnels'] = 0;
$config['poller_modules']['loadbalancer'] = 0;
$config['poller_modules']['cisco-cbqos'] = 0;
$config['poller_modules']['cisco-eigrp'] = 0;
$config['poller_modules']['aruba-controller'] = 0;
// То же для discovery-модулей.
$config['discovery_modules']['junose-atm-vp'] = 0;
$config['discovery_modules']['bgp-peers'] = 0;
$config['discovery_modules']['mac-accounting'] = 0;
$config['discovery_modules']['sla'] = 0;
$config['discovery_modules']['pseudowires'] = 0;
$config['discovery_modules']['cisco-cbqos'] = 0;
$config['discovery_modules']['virtual-machines'] = 0;
$config['discovery_modules']['printersupplies'] = 0;
$config['discovery_modules']['p2p-radios'] = 0;
