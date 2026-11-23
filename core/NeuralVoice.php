<?php

namespace Cineva;

/**
 * NeuralVoice
 *
 * Microsoft neural text-to-speech (the voices of Microsoft Edge's Read Aloud: id-ID-GadisNeural,
 * id-ID-ArdiNeural, …) synthesized by the Cineva server, so it works from any browser.
 *
 * The service only accepts connections that present the Read Aloud extension as their origin —
 * a header web pages cannot set (they get HTTP 403) — which is why this runs in PHP.
 * Protocol as implemented by the edge-tts projects. It is not an official API and may change.
 */
class NeuralVoice
{
  private const HOST = 'speech.platform.bing.com';
  private const PATH = '/consumer/speech/synthesize/readaloud/edge/v1';
  private const TOKEN = '6A5AA1D4EAFF4E9FB37E23D68491D6F4';
  private const CHROMIUM = '143.0.3650.75';
  private const ORIGIN = 'chrome-extension://jdiccldimpdaibmpdkjnbmckianbfold';
  private const FORMAT = 'audio-24khz-48kbitrate-mono-mp3';
  public const BITRATE = 48000;

  /** Seconds to add to the local clock (learned from the server Date header on a 403). */
  private static float $skew = 0;

  /**
   * Synthesize text to MP3 bytes.
   *
   * @param string $voice short name (id-ID-GadisNeural) or full service name
   * @param float  $rate  1 = normal speed
   * @param float  $pitch 1 = normal pitch
   */
  public static function synthesize(string $text, string $voice = 'id-ID-GadisNeural', float $rate = 1, float $pitch = 1): string
  {
    $text = trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', ' ', $text));
    if ($text === '') {
      throw new \InvalidArgumentException('Nothing to say: the text is empty');
    }
    if (strlen($text) > 3000) {
      throw new \InvalidArgumentException('The narration is too long for one scene (max 3000 characters)');
    }

    try {
      return self::attempt($text, $voice, $rate, $pitch);
    } catch (\RuntimeException $e) {
      // a 403 is often a clock difference: the server Date fixed the skew, try once more
      if ($e->getCode() === 403) {
        return self::attempt($text, $voice, $rate, $pitch);
      }
      throw $e;
    }
  }

  /** Neural voices per language; the first one is the default (mirror of Cineva.EDGE_VOICES). */
  public const VOICES = [
    'id-ID' => ['id-ID-GadisNeural', 'id-ID-ArdiNeural'],
    'jv-ID' => ['jv-ID-SitiNeural', 'jv-ID-DimasNeural'],
    'su-ID' => ['su-ID-TutiNeural', 'su-ID-JajangNeural'],
    'ms-MY' => ['ms-MY-YasminNeural', 'ms-MY-OsmanNeural'],
    'en-US' => ['en-US-AriaNeural', 'en-US-GuyNeural', 'en-US-JennyNeural', 'en-US-EmmaMultilingualNeural', 'en-US-AndrewMultilingualNeural'],
    'en-GB' => ['en-GB-SoniaNeural', 'en-GB-RyanNeural'],
  ];

  /** The voice for settings: a full neural name, a part of one ("Ardi"), or the language default. */
  public static function voiceFor(string $voice, string $lang): string
  {
    if (preg_match('/Neural$/', $voice)) {
      return $voice;
    }
    $list = self::VOICES[$lang] ?? self::VOICES['id-ID'];
    foreach ($list as $name) {
      if ($voice !== '' && stripos($name, $voice) !== false) {
        return $name;
      }
    }
    return $list[0];
  }

  /** Seconds of an MP3 made by synthesize() (constant bitrate). */
  public static function duration(string $mp3): float
  {
    return round(strlen($mp3) * 8 / self::BITRATE, 2);
  }

  private static function attempt(string $text, string $voice, float $rate, float $pitch): string
  {
    $socket = self::connect();
    try {
      $now = gmdate('D M d Y H:i:s') . ' GMT+0000 (Coordinated Universal Time)';
      self::send($socket, "X-Timestamp:$now\r\nContent-Type:application/json; charset=utf-8\r\nPath:speech.config\r\n\r\n"
        . '{"context":{"synthesis":{"audio":{"metadataoptions":{"sentenceBoundaryEnabled":"false","wordBoundaryEnabled":"false"},'
        . '"outputFormat":"' . self::FORMAT . "\"}}}}\r\n");

      $ssml = "<speak version='1.0' xmlns='http://www.w3.org/2001/10/synthesis' xml:lang='en-US'>"
        . "<voice name='" . self::voiceName($voice) . "'><prosody pitch='" . self::hz($pitch) . "' rate='" . self::pct($rate) . "' volume='+0%'>"
        . htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</prosody></voice></speak>';
      self::send($socket, 'X-RequestId:' . bin2hex(random_bytes(16)) . "\r\nContent-Type:application/ssml+xml\r\nX-Timestamp:{$now}Z\r\nPath:ssml\r\n\r\n$ssml");

      $audio = '';
      while (true) {
        [$opcode, $payload] = self::read($socket);
        if ($opcode === 2) {
          // binary: 2 bytes header length, headers, then audio
          $length = unpack('n', substr($payload, 0, 2))[1];
          $headers = substr($payload, 2, $length);
          if (str_contains($headers, 'Path:audio')) {
            $audio .= substr($payload, 2 + $length);
          }
        } elseif ($opcode === 1 && str_contains($payload, 'Path:turn.end')) {
          break;
        } elseif ($opcode === 8) {
          break;
        }
      }
      if ($audio === '') {
        throw new \RuntimeException('The voice service returned no audio (check the voice name)');
      }
      return $audio;
    } finally {
      @fwrite($socket, self::frame('', 8));
      fclose($socket);
    }
  }

  /** Open the TLS socket and upgrade it to a WebSocket. */
  private static function connect()
  {
    $context = stream_context_create(['ssl' => ['peer_name' => self::HOST, 'SNI_enabled' => true, 'verify_peer' => true]]);
    $socket = @stream_socket_client('tls://' . self::HOST . ':443', $errno, $error, 15, STREAM_CLIENT_CONNECT, $context);
    if (!$socket) {
      throw new \RuntimeException('Cannot reach the voice service (' . self::HOST . "): $error"
        . (stripos($error, 'certificate') !== false ? ' — set curl.cainfo / openssl.cafile in php.ini' : ''));
    }
    stream_set_timeout($socket, 30);

    $major = explode('.', self::CHROMIUM)[0];
    $query = http_build_query([
      'TrustedClientToken' => self::TOKEN,
      'Sec-MS-GEC' => self::secMsGec(),
      'Sec-MS-GEC-Version' => '1-' . self::CHROMIUM,
      'ConnectionId' => bin2hex(random_bytes(16)),
    ]);
    $key = base64_encode(random_bytes(16));
    $request = implode("\r\n", [
      'GET ' . self::PATH . "?$query HTTP/1.1",
      'Host: ' . self::HOST,
      'Upgrade: websocket',
      'Connection: Upgrade',
      "Sec-WebSocket-Key: $key",
      'Sec-WebSocket-Version: 13',
      'Pragma: no-cache',
      'Cache-Control: no-cache',
      'Origin: ' . self::ORIGIN,
      "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/$major.0.0.0 Safari/537.36 Edg/$major.0.0.0",
      'Accept-Language: en-US,en;q=0.9',
      'Cookie: muid=' . strtoupper(bin2hex(random_bytes(16))) . ';',
    ]) . "\r\n\r\n";
    fwrite($socket, $request);

    $response = '';
    while (!str_contains($response, "\r\n\r\n")) {
      $chunk = fread($socket, 8192);
      if ($chunk === '' || $chunk === false) {
        throw new \RuntimeException('The voice service closed the connection during the handshake');
      }
      $response .= $chunk;
    }
    if (!preg_match('#^HTTP/1\.1 (\d{3})#', $response, $m) || $m[1] !== '101') {
      $code = (int) ($m[1] ?? 0);
      if ($code === 403 && preg_match('/^Date: (.+)$/mi', $response, $d) && ($server = strtotime(trim($d[1])))) {
        self::$skew += $server - microtime(true);
      }
      fclose($socket);
      throw new \RuntimeException("The voice service refused the connection (HTTP $code)", $code);
    }
    return $socket;
  }

  /** The time-based token the service expects: sha256 of Windows file-time (5-minute steps) + token. */
  private static function secMsGec(): string
  {
    $ticks = microtime(true) + self::$skew + 11644473600;
    $ticks -= fmod($ticks, 300);
    return strtoupper(hash('sha256', sprintf('%.0f', $ticks * 1e7) . self::TOKEN));
  }

  private static function voiceName(string $voice): string
  {
    if (str_starts_with($voice, 'Microsoft Server Speech')) {
      return htmlspecialchars($voice, ENT_XML1 | ENT_QUOTES);
    }
    if (!preg_match('/^([a-z]{2,})-([A-Z]{2,})-(.+Neural)$/', $voice, $m)) {
      throw new \InvalidArgumentException("Unknown neural voice \"$voice\" (expected a name like id-ID-GadisNeural)");
    }
    [, $lang, $region, $name] = $m;
    if (str_contains($name, '-')) {
      [$extra, $name] = explode('-', $name, 2);
      $region .= "-$extra";
    }
    return "Microsoft Server Speech Text to Speech Voice ($lang-$region, $name)";
  }

  private static function pct(float $rate): string
  {
    $v = (int) round(($rate - 1) * 100);
    return ($v >= 0 ? '+' : '') . $v . '%';
  }

  private static function hz(float $pitch): string
  {
    $v = (int) round(($pitch - 1) * 50);
    return ($v >= 0 ? '+' : '') . $v . 'Hz';
  }

  /* ── WebSocket framing (client side: frames are masked) ── */

  private static function send($socket, string $text): void
  {
    fwrite($socket, self::frame($text, 1));
  }

  private static function frame(string $payload, int $opcode): string
  {
    $length = strlen($payload);
    $head = chr(0x80 | $opcode);
    if ($length < 126) {
      $head .= chr(0x80 | $length);
    } elseif ($length < 65536) {
      $head .= chr(0x80 | 126) . pack('n', $length);
    } else {
      $head .= chr(0x80 | 127) . pack('J', $length);
    }
    $mask = random_bytes(4);
    $masked = '';
    for ($i = 0; $i < $length; $i++) {
      $masked .= $payload[$i] ^ $mask[$i % 4];
    }
    return $head . $mask . $masked;
  }

  /** Read one whole message (joins fragments, answers pings). Returns [opcode, payload]. */
  private static function read($socket): array
  {
    $message = '';
    $type = null;
    while (true) {
      $head = self::exact($socket, 2);
      $fin = (ord($head[0]) & 0x80) !== 0;
      $opcode = ord($head[0]) & 0x0F;
      $length = ord($head[1]) & 0x7F;
      if ($length === 126) {
        $length = unpack('n', self::exact($socket, 2))[1];
      } elseif ($length === 127) {
        $length = unpack('J', self::exact($socket, 8))[1];
      }
      $masked = (ord($head[1]) & 0x80) !== 0;
      $mask = $masked ? self::exact($socket, 4) : '';
      $payload = $length ? self::exact($socket, $length) : '';
      if ($masked) {
        for ($i = 0; $i < $length; $i++) {
          $payload[$i] = $payload[$i] ^ $mask[$i % 4];
        }
      }
      if ($opcode === 9) {
        fwrite($socket, self::frame($payload, 10)); // ping → pong
        continue;
      }
      if ($opcode === 10) {
        continue;
      }
      if ($opcode === 8) {
        return [8, $payload];
      }
      if ($opcode !== 0) {
        $type = $opcode;
      }
      $message .= $payload;
      if ($fin) {
        return [$type ?? $opcode, $message];
      }
    }
  }

  private static function exact($socket, int $length): string
  {
    $data = '';
    while (strlen($data) < $length) {
      $chunk = fread($socket, $length - strlen($data));
      if ($chunk === '' || $chunk === false) {
        $meta = stream_get_meta_data($socket);
        throw new \RuntimeException($meta['timed_out'] ? 'The voice service timed out' : 'The voice service closed the connection');
      }
      $data .= $chunk;
    }
    return $data;
  }
}
