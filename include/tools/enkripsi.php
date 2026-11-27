<?php 

class lock_data {
  private $key ;
  
  public function __construct(){
    $this->key = "";
  }

  private function encrypt($plaintext, $key){
      $plaintext = (string) $plaintext;
      $key = (string) $key;

      if ($key === '') {
          throw new InvalidArgumentException(
              'Encryption key cannot be empty.'
          );
      }

      $alphabet = "abcdefghijklmnopqrstuvwxyz0123456789@.";
      $alphabet_len = strlen($alphabet);
      $key_len = strlen($key);
      $result = "";

      for ($i = 0, $len = strlen($plaintext); $i < $len; $i++) {
          $char = $plaintext[$i];
          $position = strpos($alphabet, $char);

          if ($position !== false) {
              $new_position = (
                  $position + ord($key[$i % $key_len])
              ) % $alphabet_len;

              $result .= $alphabet[$new_position];
          } else {
              $result .= $char;
          }
      }

      return $result;
  }

  private function decrypt($ciphertext, $key){
      $ciphertext = (string) $ciphertext;
      $key = (string) $key;

      $alphabet = "abcdefghijklmnopqrstuvwxyz0123456789@.";
      $key_len = strlen($key);
      $result = "";

      for ($i = 0; $i < strlen($ciphertext); $i++) {
        $char = $ciphertext[$i];
        $position = strpos($alphabet, $char);
        if ($position !== false) {
          $new_position = ($position - ord($key[$i % $key_len]) + strlen($alphabet)) % strlen($alphabet);
          $result .= $alphabet[$new_position];
        } else {
          $result .= $char;
        }
      }
      return $result;
  } 

  private function encryptTokenTransaction($plaintext, $key){
    $alphabet = "abcdefghijklmnopqrstuvwxyz0123456789";
    $key_len  = strlen($key);
    $result = "";

    for ($i = 0; $i < strlen($plaintext); $i++) {
      $char = $plaintext[$i];
      $position = strpos($alphabet, $char);
      if ($position !== false) {
        $new_position = ($position + ord($key[$i % $key_len])) % strlen($alphabet);
        $result .= $alphabet[$new_position];
      } else {
        $result .= $char;
      }
    }
    return $result;
  }

  private function decryptTokenTransaction($ciphertext, $key){
      $alphabet = "abcdefghijklmnopqrstuvwxyz0123456789";
      $key_len = strlen($key);
      $result = "";

      for ($i = 0; $i < strlen($ciphertext); $i++) {
        $char = $ciphertext[$i];
        $position = strpos($alphabet, $char);
        if ($position !== false) {
          $new_position = ($position - ord($key[$i % $key_len]) + strlen($alphabet)) % strlen($alphabet);
          $result .= $alphabet[$new_position];
        } else {
          $result .= $char;
        }
      }
      return $result;
  } 

// ==============================================================================================


  public function useEncrypt($value){
    return $this->encrypt($value, $this->key);
  }

  public function useDecrypt($value){
    return $this->decrypt($value, $this->key);
  }

  public function createTokenTransaction($feature, $action){
    date_default_timezone_set('Asia/Jakarta');
    $value = strtolower($feature) . '-' . strtolower($action) . '-' . date('Ymd') . '-' . date('Hi');
    return $this->encryptTokenTransaction($value, $this->key);
  }

  public function reverseTokenTransaction($value){
    date_default_timezone_set('Asia/Jakarta');
    $reverse = $this->decryptTokenTransaction($value, $this->key);
    $reverse = explode('-', $reverse);
    return array('feature' => $reverse[0], 'action' => $reverse[1], 'date' => $reverse[2], 'time' => $reverse[3]);

  }
  
}



?>