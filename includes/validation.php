<?php

class Validator {
    private function sterilizationValue( $data ) {
        $data = trim( $data );
        $data = strip_tags( $data );
        $data = htmlspecialchars( $data );
        $data = filter_var( $data, FILTER_SANITIZE_STRING );
        return $data;
    }

    public function emailValidation( $data ) {
        $data = $this->sterilizationValue( $data );
        if ( $data != '' ) {
            if ( filter_var( $data, FILTER_VALIDATE_EMAIL ) ) {
                return [ 'is_valid'=> TRUE, 'data'=>$data ];
            } else {
                return [ 'is_valid'=> FALSE, 'message' => 'Please enter a valid value.' ];
            }
        } else {
            return [ 'is_valid'=> FALSE, 'message' => 'Please fill email input.' ];
        }
    }

    public function passwordValidation( $data ) {
        $data = $this->sterilizationValue( $data );
        if ( $data != '' ) {
            if ( strlen( $data ) >= 8 && strlen( $data ) <= 16 ) {
                if ( preg_match( '/[A-Z]/', $data ) && preg_match( '/[a-z]/', $data ) && preg_match( '/[0-9]/', $data ) ) {
                    return [ 'is_valid'=> TRUE, 'data'=>$data ];

                } else {
                    return [ 'is_valid'=> FALSE, 'message' => 'Please ensure your password contains at least one uppercase letter, one lowercase letter and one number.' ];
                }
            } else {
                return [ 'is_valid'=> FALSE, 'message' => 'Please ensure your password is greater than 8 and less than 16.' ];
            }
        } else {
            return [ 'is_valid'=> FALSE, 'message' => 'Please fill password input.' ];
        }

    }

    public function textInpValiation( $data ) {
        $data = $this->sterilizationValue( $data );
        if ( is_string( $data ) ) {
            if ( strlen( $data ) >= 2 && strlen( $data ) <= 16 ) {
                return [ 'is_valid'=> true, 'data'=>$data ];
            } else {
                return [ 'is_valid'=> FALSE, 'message' => 'Please ensure your full name is greater than 2 and less than 16.' ];

            }
        }else{
            return [ 'is_valid'=> FALSE, 'message' => 'Please enter a valid value.' ];
        }
    }
}

