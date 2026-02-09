<?php
namespace WordSanitizer\Services;

class BloopService {

        public static function Sanitize(array $sensitivewords, string $word) : string{
            
            $newString      = '';
            $matchesFound   = [];
            $iterator       = self::iterator($sensitivewords);
            foreach ($iterator as $key => $value) {
                            $compare = strtolower(trim($value));
                            //look for full words in a message not just any string should match criteria
                            if (preg_match('/\b' . preg_quote($compare, '/') . '\b/', $word)) {
                               $matchesFound[$compare] = str_repeat('*',strlen($compare));
                            } 
            }

            $newString = str_replace(array_keys($matchesFound), array_values($matchesFound),$word);

            return $newString;
        }

        // should handle even large table data with waisting memory should not be directly accessed
        private static function iterator(array $words) {
                foreach ($words as $key => $value) {
                    yield $value['Word'];
                }
        }

}