<?php

declare(strict_types=1);

trait OpenSprinklerLocalLib
{
    public static $IS_UNAUTHORIZED = IS_EBASE + 10;
    public static $IS_FORBIDDEN = IS_EBASE + 11;
    public static $IS_SERVERERROR = IS_EBASE + 12;
    public static $IS_HTTPERROR = IS_EBASE + 13;
    public static $IS_INVALIDDATA = IS_EBASE + 14;

    private function GetFormStatus()
    {
        $formStatus = $this->GetCommonFormStatus();

        $formStatus[] = ['code' => self::$IS_UNAUTHORIZED, 'icon' => 'error', 'caption' => 'Instance is inactive (unauthorized)'];
        $formStatus[] = ['code' => self::$IS_FORBIDDEN, 'icon' => 'error', 'caption' => 'Instance is inactive (forbidden)'];
        $formStatus[] = ['code' => self::$IS_SERVERERROR, 'icon' => 'error', 'caption' => 'Instance is inactive (server error)'];
        $formStatus[] = ['code' => self::$IS_HTTPERROR, 'icon' => 'error', 'caption' => 'Instance is inactive (http error)'];
        $formStatus[] = ['code' => self::$IS_INVALIDDATA, 'icon' => 'error', 'caption' => 'Instance is inactive (invalid data)'];

        return $formStatus;
    }

    public static $STATUS_INVALID = 0;
    public static $STATUS_VALID = 1;
    public static $STATUS_RETRYABLE = 2;

    private function CheckStatus()
    {
        switch ($this->GetStatus()) {
            case IS_ACTIVE:
                $class = self::$STATUS_VALID;
                break;
            case self::$IS_SERVERERROR:
            case self::$IS_HTTPERROR:
            case self::$IS_INVALIDDATA:
                $class = self::$STATUS_RETRYABLE;
                break;
            default:
                $class = self::$STATUS_INVALID;
                break;
        }

        return $class;
    }

    public static $WEATHER_STATUS_OK = 0;
    public static $WEATHER_STATUS_REQUEST_NOT_RECEIVED = -1;
    public static $WEATHER_STATUS_CANNOT_CONNECT = -2;
    public static $WEATHER_STATUS_REQUEST_TIMEOUT = -3;
    public static $WEATHER_STATUS_EMPTY = -4;
    public static $WEATHER_STATUS_BAD_DATA = 1;
    public static $WEATHER_STATUS_INSUFFICIENT_DATA = 10;
    public static $WEATHER_STATUS_MISSING_FIELD = 11;
    public static $WEATHER_STATUS_API_ERROR = 12;
    public static $WEATHER_STATUS_LOCATION_ERROR = 2;
    public static $WEATHER_STATUS_LOCATION_SERVICE_API_ERROR = 20;
    public static $WEATHER_STATUS_NO_LOCATION_FOUND = 21;
    public static $WEATHER_STATUS_INVALID_LOCATON_FORMAT = 22;
    public static $WEATHER_STATUS_PWS_ERROR = 3;
    public static $WEATHER_STATUS_INVALID_PWS_ID = 30;
    public static $WEATHER_STATUS_INVALID_PWS_API_KEY = 31;
    public static $WEATHER_STATUS_PWS_AUTH_ERROR = 32;
    public static $WEATHER_STATUS_PWS_NOT_SUPPORTED = 33;
    public static $WEATHER_STATUS_PWS_NOT_PROVIDED = 34;
    public static $WEATHER_STATUS_ADJUSTMENT_METHOD_ERROR = 4;
    public static $WEATHER_STATUS_ADJUSTMENT_METHOD_UNSUPPORTED = 40;
    public static $WEATHER_STATUS_ADJUSTMENT_METHOD_INVALID = 41;
    public static $WEATHER_STATUS_ADJUSTMENT_OPTION_ERROR = 5;
    public static $WEATHER_STATUS_ADJUSTMENT_OPTION_MALFORMED = 50;
    public static $WEATHER_STATUS_ADJUSTMENT_OPTION_MISSING = 51;
    public static $WEATHER_STATUS_UNEXPECTED_ERROR = 99;

    public static $WEATHER_REASON_OK = 0;				// last update successful
    public static $WEATHER_REASON_PENDING = 1;			// no update attempted yet / in progress
    public static $WEATHER_REASON_NETWORK_DOWN = 2;		// no network connection
    public static $WEATHER_REASON_LOW_MEMORY = 3;		// free heap too low to start request
    public static $WEATHER_REASON_NO_URL = 4;			// weather server URL not configured
    public static $WEATHER_REASON_CONNECT_FAILED = 5;	// could not connect to weather server
    public static $WEATHER_REASON_TIMEOUT = 6;			// request timed out
    public static $WEATHER_REASON_EMPTY_RESPONSE = 7;	// server returned an empty response
    public static $WEATHER_REASON_NO_RESPONSE = 8;		// no/invalid data received from server
    public static $WEATHER_REASON_SERVER_ERROR = 9;		// weather server returned an error code (errCode>0)
    public static $WEATHER_REASON_STALE = 10;			// cached weather data is stale
    public static $WEATHER_REASON_DNS_FAILED = 11;		// weather server hostname could not be resolved

    public static $REBOOT_CAUSE_NONE = 0;
    public static $REBOOT_CAUSE_RESET = 1;
    public static $REBOOT_CAUSE_BUTTON = 2;
    public static $REBOOT_CAUSE_TO_AP_MODE = 3;
    public static $REBOOT_CAUSE_TIMER = 4;
    public static $REBOOT_CAUSE_API = 5;
    public static $REBOOT_CAUSE_TO_CLIENT_MODE = 6;
    public static $REBOOT_CAUSE_FWUPDATE = 7;
    public static $REBOOT_CAUSE_WEATHER_FAIL = 8;
    public static $REBOOT_CAUSE_NETWORK_FAIL = 9;
    public static $REBOOT_CAUSE_NTP_SYNC = 10;
    public static $REBOOT_CAUSE_POWERON = 99;

    public static $NUM_SEQUENTIAL_GROUPS = 4;
    public static $PARALLEL_GROUP = 255;

    public static $WEATHER_METHOD_MANUAL = 0;
    public static $WEATHER_METHOD_ZIMMERMAN = 1;
    public static $WEATHER_METHOD_AUTORAINDELY = 2;
    public static $WEATHER_METHOD_ETO = 3;
    public static $WEATHER_METHOD_MONTHLY = 4;

    public static $SENSOR_TYPE_NONE = 0;
    public static $SENSOR_TYPE_RAIN = 1;
    public static $SENSOR_TYPE_FLOW = 2;
    public static $SENSOR_TYPE_SOIL = 3;
    public static $SENSOR_TYPE_PROGRAM_SWITCH = 240;

    public static $SENSOR_OPTION_NORMALLY_CLOSE = 0;
    public static $SENSOR_OPTION_NORMALLY_OPEN = 1;

    public static $STATION_STATE_DISABLED = 0;
    public static $STATION_STATE_READY = 1;
    public static $STATION_STATE_QUEUED = 2;
    public static $STATION_STATE_WATERING = 3;
    public static $STATION_STATE_CLOSED = 10;
    public static $STATION_STATE_OPENED = 11;

    public static $PROGRAM_STATE_DISABLED = 0;
    public static $PROGRAM_STATE_READY = 1;
    public static $PROGRAM_STATE_QUEUED = 2;
    public static $PROGRAM_STATE_RUNNING = 3;

    public static $PROGRAM_START_NOP = 0;
    public static $PROGRAM_START_WITHOUT_WEATHER = 1;
    public static $PROGRAM_START_WITH_WEATHER = 2;

    public static $PROGRAM_DAY_RESTRICTION_NONE = 0;
    public static $PROGRAM_DAY_RESTRICTION_ODD = 1;
    public static $PROGRAM_DAY_RESTRICTION_EVEN = 2;

    public static $PROGRAM_SCHEDULE_TYPE_WEEKDAY = 0;
    public static $PROGRAM_SCHEDULE_TYPE_INTERVAL = 1;

    public static $PROGRAM_STARTTIME_TYPE_REPEATING = 0;
    public static $PROGRAM_STARTTIME_TYPE_FIXED = 1;

    public static $LOG_GROUPBY_NONE = 0;
    public static $LOG_GROUPBY_DATE = 1;
    public static $LOG_GROUPBY_SID = 2;
    public static $LOG_GROUPBY_SNAME = 3;

    // Definition der eigenen (statischen) Variablenprofile; false, wenn unbekannt
    private function ModuleVarProfile(string $ident): false|array
    {
        switch ($ident) {
            case 'OpenSprinkler.SensorState':
                $associations = [
                    ['Wert' => false, 'Name' => '-', 'Farbe' => -1],
                    ['Wert' => true, 'Name' => $this->Translate('triggered'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_BOOLEAN,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'OpenSprinkler.StationState':
                $associations = [
                    ['Wert' => self::$STATION_STATE_DISABLED, 'Name' => $this->Translate('disabled'), 'Farbe' => -1],
                    ['Wert' => self::$STATION_STATE_READY, 'Name' => $this->Translate('ready'), 'Farbe' => -1],
                    ['Wert' => self::$STATION_STATE_QUEUED, 'Name' => $this->Translate('queued'), 'Farbe' => -1],
                    ['Wert' => self::$STATION_STATE_WATERING, 'Name' => $this->Translate('watering'), 'Farbe' => -1],
                    ['Wert' => self::$STATION_STATE_CLOSED, 'Name' => $this->Translate('closed'), 'Farbe' => -1],
                    ['Wert' => self::$STATION_STATE_OPENED, 'Name' => $this->Translate('opened'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'OpenSprinkler.ProgramStart':
                $associations = [
                    ['Wert' => self::$PROGRAM_START_NOP, 'Name' => '-', 'Farbe' => -1],
                    ['Wert' => self::$PROGRAM_START_WITHOUT_WEATHER, 'Name' => $this->Translate('without weather adjustment'), 'Farbe' => -1],
                    ['Wert' => self::$PROGRAM_START_WITH_WEATHER, 'Name' => $this->Translate('with weather adjustment'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'OpenSprinkler.Duration':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' s',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Hourglass',
                    'associations' => [],
                ];
                break;
            case 'OpenSprinkler.WateringLevel':
                $associations = [
                    ['Wert' => 1, 'Name' => '%d%%', 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 250,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'OpenSprinkler.RainDelayDuration':
                $def = [
                    'varType'      => VARIABLETYPE_STRING,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Hourglass',
                    'associations' => [],
                ];
                break;
            case 'OpenSprinkler.RainDelayDays':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' d',
                    'min'          => 0,
                    'max'          => 99,
                    'stepSize'     => 1,
                    'digits'       => 0,
                    'icon'         => 'Hourglass',
                    'associations' => [],
                ];
                break;
            case 'OpenSprinkler.RainDelayHours':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' h',
                    'min'          => 0,
                    'max'          => 23,
                    'stepSize'     => 1,
                    'digits'       => 0,
                    'icon'         => 'Hourglass',
                    'associations' => [],
                ];
                break;
            case 'OpenSprinkler.RainDelayAction':
                $associations = [
                    ['Wert' => 0, 'Name' => $this->Translate('Set'), 'Farbe' => -1],
                    ['Wert' => 1, 'Name' => $this->Translate('Clear'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'OpenSprinkler.StopAllStations':
                $associations = [
                    ['Wert' => 0, 'Name' => $this->Translate('Execute'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'OpenSprinkler.PauseQueueDuration':
                $def = [
                    'varType'      => VARIABLETYPE_STRING,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Hourglass',
                    'associations' => [],
                ];
                break;
            case 'OpenSprinkler.PauseQueueHours':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' h',
                    'min'          => 0,
                    'max'          => 99,
                    'stepSize'     => 1,
                    'digits'       => 0,
                    'icon'         => 'Hourglass',
                    'associations' => [],
                ];
                break;
            case 'OpenSprinkler.PauseQueueMinutes':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' m',
                    'min'          => 0,
                    'max'          => 59,
                    'stepSize'     => 1,
                    'digits'       => 0,
                    'icon'         => 'Hourglass',
                    'associations' => [],
                ];
                break;
            case 'OpenSprinkler.PauseQueueSeconds':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' s',
                    'min'          => 0,
                    'max'          => 59,
                    'stepSize'     => 1,
                    'digits'       => 0,
                    'icon'         => 'Hourglass',
                    'associations' => [],
                ];
                break;
            case 'OpenSprinkler.StationStartManuallyDuration':
                $def = [
                    'varType'      => VARIABLETYPE_STRING,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Hourglass',
                    'associations' => [],
                ];
                break;
            case 'OpenSprinkler.StationStartManuallyHours':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' h',
                    'min'          => 0,
                    'max'          => 18,
                    'stepSize'     => 1,
                    'digits'       => 0,
                    'icon'         => 'Hourglass',
                    'associations' => [],
                ];
                break;
            case 'OpenSprinkler.StationStartManuallyMinutes':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' m',
                    'min'          => 0,
                    'max'          => 59,
                    'stepSize'     => 1,
                    'digits'       => 0,
                    'icon'         => 'Hourglass',
                    'associations' => [],
                ];
                break;
            case 'OpenSprinkler.StationStartManuallySeconds':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' s',
                    'min'          => 0,
                    'max'          => 59,
                    'stepSize'     => 1,
                    'digits'       => 0,
                    'icon'         => 'Hourglass',
                    'associations' => [],
                ];
                break;
            case 'OpenSprinkler.Wifi':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' dBm',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Intensity',
                    'associations' => [],
                ];
                break;
            case 'OpenSprinkler.KB':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' KB',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'OpenSprinkler.WeatherQueryStatus':
                $associations = [];
                foreach ($this->WeatherStatusMapping() as $value => $name) {
                    $associations[] = ['Wert' => $value, 'Name' => $this->Translate($name), 'Farbe' => -1];
                }
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'OpenSprinkler.RebootCause':
                $associations = [
                    ['Wert' => self::$REBOOT_CAUSE_NONE, 'Name' => $this->Translate('None'), 'Farbe' => -1],
                    ['Wert' => self::$REBOOT_CAUSE_RESET, 'Name' => $this->Translate('Factory reset'), 'Farbe' => -1],
                    ['Wert' => self::$REBOOT_CAUSE_BUTTON, 'Name' => $this->Translate('Triggered by buttons'), 'Farbe' => -1],
                    ['Wert' => self::$REBOOT_CAUSE_TO_AP_MODE, 'Name' => $this->Translate('Reset to AP mode'), 'Farbe' => -1],
                    ['Wert' => self::$REBOOT_CAUSE_TIMER, 'Name' => $this->Translate('Web request'), 'Farbe' => -1],
                    ['Wert' => self::$REBOOT_CAUSE_API, 'Name' => $this->Translate('Web request'), 'Farbe' => -1],
                    ['Wert' => self::$REBOOT_CAUSE_TO_CLIENT_MODE, 'Name' => $this->Translate('Switch from AP to client mode'), 'Farbe' => -1],
                    ['Wert' => self::$REBOOT_CAUSE_FWUPDATE, 'Name' => $this->Translate('Firmware update'), 'Farbe' => -1],
                    ['Wert' => self::$REBOOT_CAUSE_WEATHER_FAIL, 'Name' => $this->Translate('Weather call failed for more than 24 hours'), 'Farbe' => -1],
                    ['Wert' => self::$REBOOT_CAUSE_NETWORK_FAIL, 'Name' => $this->Translate('Network failed for too many times'), 'Farbe' => -1],
                    ['Wert' => self::$REBOOT_CAUSE_NTP_SYNC, 'Name' => $this->Translate('Reboot due to first-time NTP sync'), 'Farbe' => -1],
                    ['Wert' => self::$REBOOT_CAUSE_POWERON, 'Name' => $this->Translate('Power on'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'OpenSprinkler.Current':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' mA',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'OpenSprinkler.ProgramDayRestriction':
                $associations = [
                    ['Wert' => self::$PROGRAM_DAY_RESTRICTION_NONE, 'Name' => $this->Translate('none'), 'Farbe' => -1],
                    ['Wert' => self::$PROGRAM_DAY_RESTRICTION_ODD, 'Name' => $this->Translate('odd'), 'Farbe' => -1],
                    ['Wert' => self::$PROGRAM_DAY_RESTRICTION_EVEN, 'Name' => $this->Translate('even'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'OpenSprinkler.ProgramScheduleType':
                $associations = [
                    ['Wert' => self::$PROGRAM_SCHEDULE_TYPE_WEEKDAY, 'Name' => $this->Translate('weekday'), 'Farbe' => -1],
                    ['Wert' => self::$PROGRAM_SCHEDULE_TYPE_INTERVAL, 'Name' => $this->Translate('Interval'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'OpenSprinkler.ProgramStarttimeType':
                $associations = [
                    ['Wert' => self::$PROGRAM_STARTTIME_TYPE_REPEATING, 'Name' => $this->Translate('repeating'), 'Farbe' => -1],
                    ['Wert' => self::$PROGRAM_STARTTIME_TYPE_FIXED, 'Name' => $this->Translate('fixed'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'OpenSprinkler.SummaryGroupBy':
                $associations = [
                    ['Wert' => self::$LOG_GROUPBY_NONE, 'Name' => $this->Translate('None'), 'Farbe' => -1],
                    ['Wert' => self::$LOG_GROUPBY_DATE, 'Name' => $this->Translate('Date'), 'Farbe' => -1],
                    ['Wert' => self::$LOG_GROUPBY_SID, 'Name' => $this->Translate('Station ID'), 'Farbe' => -1],
                    ['Wert' => self::$LOG_GROUPBY_SNAME, 'Name' => $this->Translate('Station name'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'OpenSprinkler.SummaryDays':
                $associations = [
                    ['Wert' => 0, 'Name' => $this->Translate('today only'), 'Farbe' => -1],
                    ['Wert' => 1, 'Name' => '%d', 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 90,
                    'stepSize'     => 1,
                    'digits'       => 0,
                    'icon'         => 'Hourglass',
                    'associations' => $associations,
                ];
                break;
            case 'OpenSprinkler.IrrigationDurationHours':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' h',
                    'min'          => 0,
                    'max'          => 18,
                    'stepSize'     => 1,
                    'digits'       => 0,
                    'icon'         => 'Hourglass',
                    'associations' => [],
                ];
                break;
            case 'OpenSprinkler.IrrigationDurationMinutes':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' m',
                    'min'          => 0,
                    'max'          => 59,
                    'stepSize'     => 1,
                    'digits'       => 0,
                    'icon'         => 'Hourglass',
                    'associations' => [],
                ];
                break;
            case 'OpenSprinkler.IrrigationDurationSeconds':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' s',
                    'min'          => 0,
                    'max'          => 59,
                    'stepSize'     => 1,
                    'digits'       => 0,
                    'icon'         => 'Hourglass',
                    'associations' => [],
                ];
                break;
            case 'OpenSprinkler.WaterFlowrate':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' l/min',
                    'min'          => 0,
                    'max'          => 100,
                    'stepSize'     => 0.1,
                    'digits'       => 2,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'OpenSprinkler.WaterFlowmeter':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' l',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => 'Gauge',
                    'associations' => [],
                ];
                break;
            default:
                $def = false;
                break;
        }
        return $def;
    }

    // Namen der eigenen (statischen) Variablenprofile
    private function ModuleVarProfileNames(): array
    {
        return [
            'OpenSprinkler.SensorState',
            'OpenSprinkler.StationState',
            'OpenSprinkler.ProgramStart',
            'OpenSprinkler.Duration',
            'OpenSprinkler.WateringLevel',
            'OpenSprinkler.RainDelayDuration',
            'OpenSprinkler.RainDelayDays',
            'OpenSprinkler.RainDelayHours',
            'OpenSprinkler.RainDelayAction',
            'OpenSprinkler.StopAllStations',
            'OpenSprinkler.PauseQueueDuration',
            'OpenSprinkler.PauseQueueHours',
            'OpenSprinkler.PauseQueueMinutes',
            'OpenSprinkler.PauseQueueSeconds',
            'OpenSprinkler.StationStartManuallyDuration',
            'OpenSprinkler.StationStartManuallyHours',
            'OpenSprinkler.StationStartManuallyMinutes',
            'OpenSprinkler.StationStartManuallySeconds',
            'OpenSprinkler.Wifi',
            'OpenSprinkler.KB',
            'OpenSprinkler.WeatherQueryStatus',
            'OpenSprinkler.RebootCause',
            'OpenSprinkler.Current',
            'OpenSprinkler.ProgramDayRestriction',
            'OpenSprinkler.ProgramScheduleType',
            'OpenSprinkler.ProgramStarttimeType',
            'OpenSprinkler.SummaryGroupBy',
            'OpenSprinkler.SummaryDays',
            'OpenSprinkler.IrrigationDurationHours',
            'OpenSprinkler.IrrigationDurationMinutes',
            'OpenSprinkler.IrrigationDurationSeconds',
            'OpenSprinkler.WaterFlowrate',
            'OpenSprinkler.WaterFlowmeter',
        ];
    }

    private function InstallVarProfiles(bool $reInstall = false): void
    {
        if ($reInstall) {
            $this->SendDebug(__FUNCTION__, 'reInstall=' . $this->bool2str($reInstall), 0);
        }

        $idents = $this->ModuleVarProfileNames();
        foreach ($idents as $ident) {
            $def = $this->ModuleVarProfile($ident);
            $this->CreateVarProfile($ident, $def['varType'], $def['suffix'], $def['min'], $def['max'], $def['stepSize'], $def['digits'], $def['icon'], $def['associations'], $reInstall);
        }
    }

    // Namen der Variablenprofile je Instanz
    private function InstanceVarProfileNames(): array
    {
        return [
            $this->VarProf_Stations,
            $this->VarProf_Programs,
            $this->VarProf_PauseQueueAction,
            $this->VarProf_StationStartManually,
        ];
    }

    // Variablenprofile je Instanz (Auswahl der Bewässerungskreise und Programme, Aktionen); nur ohne Darstellungen
    private function InstallInstanceVarProfiles(): void
    {
        $this->CreateVarProfile($this->VarProf_Stations, VARIABLETYPE_INTEGER, '', 0, 0, 0, 0, '', [['Wert' => 0, 'Name' => '-']], false);
        $this->CreateVarProfile($this->VarProf_Programs, VARIABLETYPE_INTEGER, '', 0, 0, 0, 0, '', [['Wert' => 0, 'Name' => '-']], false);
        $this->CreateVarProfile($this->VarProf_PauseQueueAction, VARIABLETYPE_INTEGER, '', 0, 0, 0, 0, '', [['Wert' => 0, 'Name' => $this->Translate('Set')]], false);
        $this->CreateVarProfile($this->VarProf_StationStartManually, VARIABLETYPE_INTEGER, '', 0, 0, 0, 0, '', [['Wert' => 0, 'Name' => $this->Translate('Set')]], false);
    }

    // Auswahl der Bewässerungskreise: [['Value' => …, 'Name' => …], …]
    private function StationSelectionAssociations()
    {
        $associations = [
            [
                'Value' => 0,
                'Name'  => '-'
            ],
        ];
        $station_infos = (array) @json_decode($this->ReadAttributeString('station_infos'), true);
        foreach ($station_infos as $info) {
            if ($info['use'] == false || $info['master_id'] != 0) {
                continue;
            }
            $associations[] = [
                'Value' => $info['sid'] + 1,
                'Name'  => $info['name'],
            ];
        }
        return $associations;
    }

    // Auswahl der Programme: [['Value' => …, 'Name' => …], …]
    private function ProgramSelectionAssociations()
    {
        $associations = [
            [
                'Value' => 0,
                'Name'  => '-'
            ],
        ];
        $program_infos = (array) @json_decode($this->ReadAttributeString('program_infos'), true);
        foreach ($program_infos as $info) {
            if ($info['use'] == false) {
                continue;
            }
            $associations[] = [
                'Value' => $info['pid'] + 1,
                'Name'  => $info['name'],
            ];
        }
        return $associations;
    }

    // modulspezifische Darstellung; null = keine eigene Regel (Legacy-Profil)
    private function ModuleMaintainVariable(string $ident, string $profile, bool $withAction)
    {
        switch ($profile) {
            case $this->VarProf_Stations:
            case $this->VarProf_Programs:
                // Auswahl je Instanz, Namen aus den Daten des Geräts (nicht aus dem Profil der Instanz)
                if ($profile == $this->VarProf_Stations) {
                    $associations = $this->StationSelectionAssociations();
                } else {
                    $associations = $this->ProgramSelectionAssociations();
                }
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'associations' => [],
                ];
                foreach ($associations as $a) {
                    $def['associations'][] = ['Wert' => $a['Value'], 'Name' => $a['Name'], 'Farbe' => -1];
                }
                break;
            case $this->VarProf_PauseQueueAction:
                // im Profil nur die gerade mögliche Option, als Darstellung beide
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'associations' => [
                        ['Wert' => 0, 'Name' => $this->Translate('Set'), 'Farbe' => -1],
                        ['Wert' => 1, 'Name' => $this->Translate('Clear'), 'Farbe' => -1],
                    ],
                ];
                break;
            case $this->VarProf_StationStartManually:
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'associations' => [
                        ['Wert' => 0, 'Name' => $this->Translate('Start'), 'Farbe' => -1],
                        ['Wert' => 1, 'Name' => $this->Translate('Stop'), 'Farbe' => -1],
                    ],
                ];
                break;
            case 'OpenSprinkler.Duration':
                // Sekunden als Dauer (h:mm:ss)
                return [
                    'PRESENTATION' => VARIABLE_PRESENTATION_DURATION,
                    'FORMAT'       => 2,
                ];
            case 'OpenSprinkler.KB':
                // Wert in KB, ab 1024 KB als MB, ab 1024 MB als GB
                $intervals = [];
                $tiers = [
                    ['min' => 0, 'max' => 1, 'factor' => 1, 'suffix' => ' KB', 'digits' => 2],
                    ['min' => 1, 'max' => 1024, 'factor' => 1, 'suffix' => ' KB', 'digits' => 1],
                    ['min' => 1024, 'max' => 1024 * 1024, 'factor' => 1024, 'suffix' => ' MB', 'digits' => 1],
                    ['min' => 1024 * 1024, 'max' => 1e12, 'factor' => 1024 * 1024, 'suffix' => ' GB', 'digits' => 1],
                ];
                foreach ($tiers as $tier) {
                    $intervals[] = [
                        // Grenzen sind inklusiv: Ende knapp unter dem Beginn der nächsten Stufe
                        'IntervalMinValue'   => (float) $tier['min'],
                        'IntervalMaxValue'   => $tier['max'] == 1e12 ? 1e12 : $tier['max'] - 0.000001,
                        'ConstantActive'     => false,
                        'ConstantValue'      => '',
                        'ConversionFactor'   => $tier['factor'],
                        'PrefixActive'       => false,
                        'PrefixValue'        => '',
                        'SuffixActive'       => true,
                        'SuffixValue'        => $tier['suffix'],
                        'DigitsActive'       => true,
                        'DigitsValue'        => $tier['digits'],
                        'IconActive'         => false,
                        'IconValue'          => '',
                        'ColorActive'        => false,
                        'ColorValue'         => -1,
                        'ContentColorActive' => false,
                        'ContentColorValue'  => -1,
                    ];
                }
                return [
                    'PRESENTATION'     => VARIABLE_PRESENTATION_VALUE_PRESENTATION,
                    'SUFFIX'           => ' KB',
                    'DIGITS'           => 1,
                    'INTERVALS_ACTIVE' => true,
                    'INTERVALS'        => json_encode($intervals),
                ];
            default:
                $def = $this->ModuleVarProfile($profile);
                break;
        }
        if ($def == false) {
            return null;
        }
        return $this->VarProfile2Presentation($def, $withAction);
    }

    private function Group2String($grp)
    {
        if ($grp == 0 && $grp < self::$NUM_SEQUENTIAL_GROUPS) {
            $ret = chr(ord('A') + $grp);
        } elseif ($grp == self::$PARALLEL_GROUP) {
            $ret = 'P';
        } else {
            $ret = '?';
        }
        return $ret;
    }

    private function SensorTypeMapping(): array
    {
        return [
            self::$SENSOR_TYPE_NONE           => 'None',
            self::$SENSOR_TYPE_RAIN           => 'Rain sensor',
            self::$SENSOR_TYPE_FLOW           => 'Flow sensor',
            self::$SENSOR_TYPE_SOIL           => 'Soil sensor',
            self::$SENSOR_TYPE_PROGRAM_SWITCH => 'Program switch',
        ];
    }

    private function SensorType2String($sensorType)
    {
        $sensorTypeMap = $this->SensorTypeMapping();
        if (isset($sensorTypeMap[$sensorType])) {
            $s = $this->Translate($sensorTypeMap[$sensorType]);
        } else {
            $s = $this->Translate('Unknown sensor type') . ' ' . $sensorType;
        }
        return $s;
    }

    private function SensorOptionMapping(): array
    {
        return [
            self::$SENSOR_OPTION_NORMALLY_OPEN  => 'normally open',
            self::$SENSOR_OPTION_NORMALLY_CLOSE => 'normally closed',
        ];
    }

    private function SensorOption2String($sensorOption)
    {
        $sensorOptionMap = $this->SensorOptionMapping();
        if (isset($sensorOptionMap[$sensorOption])) {
            $s = $this->Translate($sensorOptionMap[$sensorOption]);
        } else {
            $s = $this->Translate('Unknown sensor option') . ' ' . $sensorOption;
        }
        return $s;
    }

    private function WeatherMethodMapping(): array
    {
        return [
            self::$WEATHER_METHOD_MANUAL       => 'Manual operation',
            self::$WEATHER_METHOD_ZIMMERMAN    => 'Zimmermann',
            self::$WEATHER_METHOD_AUTORAINDELY => 'Auto rain delay',
            self::$WEATHER_METHOD_ETO          => 'ETo',
            self::$WEATHER_METHOD_MONTHLY      => 'Monthly',
        ];
    }

    private function WeatherMethod2String($weatherMethod)
    {
        $weatherMethodMap = $this->WeatherMethodMapping();
        if (isset($weatherMethodMap[$weatherMethod])) {
            $s = $this->Translate($weatherMethodMap[$weatherMethod]);
        } else {
            $s = $this->Translate('Unknown weather method') . ' ' . $weatherMethod;
        }
        return $s;
    }

    private function ProgramDayRestrictionMapping(): array
    {
        return [
            self::$PROGRAM_DAY_RESTRICTION_NONE => 'none',
            self::$PROGRAM_DAY_RESTRICTION_ODD  => 'odd',
            self::$PROGRAM_DAY_RESTRICTION_EVEN => 'even',
        ];
    }

    private function ProgramDayRestriction2String($programDayRestriction)
    {
        $programDayRestrictionMap = $this->ProgramDayRestrictionMapping();
        if (isset($programDayRestrictionMap[$programDayRestriction])) {
            $s = $this->Translate($programDayRestrictionMap[$programDayRestriction]);
        } else {
            $s = $this->Translate('Unknown program day restriction') . ' ' . $programDayRestriction;
        }
        return $s;
    }

    private function ProgramDayAsOptions()
    {
        $maps = $this->ProgramDayRestrictionMapping();
        $opts = [];
        foreach ($maps as $u => $e) {
            $opts[] = [
                'caption' => $e,
                'value'   => $u,
            ];
        }
        return $opts;
    }

    private function ProgramScheduleTypeMapping(): array
    {
        return [
            self::$PROGRAM_SCHEDULE_TYPE_WEEKDAY  => 'weekday',
            self::$PROGRAM_SCHEDULE_TYPE_INTERVAL => 'interval',
        ];
    }

    private function ProgramScheduleType2String($programScheduleType)
    {
        $programScheduleTypeMap = $this->ProgramScheduleTypeMapping();
        if (isset($programScheduleTypeMap[$programScheduleType])) {
            $s = $this->Translate($programScheduleTypeMap[$programScheduleType]);
        } else {
            $s = $this->Translate('Unknown program schedule type') . ' ' . $programScheduleType;
        }
        return $s;
    }

    private function ProgramScheduleTypeAsOptions()
    {
        $maps = $this->ProgramScheduleTypeMapping();
        $opts = [];
        foreach ($maps as $u => $e) {
            $opts[] = [
                'caption' => $e,
                'value'   => $u,
            ];
        }
        return $opts;
    }

    private function ProgramStarttimeTypeMapping(): array
    {
        return [
            self::$PROGRAM_STARTTIME_TYPE_REPEATING => 'repeating',
            self::$PROGRAM_STARTTIME_TYPE_FIXED     => 'fixed',
        ];
    }

    private function ProgramStarttimeType2String($programStarttimeType)
    {
        $programStarttimeTypeMap = $this->ProgramStarttimeTypeMapping();
        if (isset($programStarttimeTypeMap[$programStarttimeType])) {
            $s = $this->Translate($programStarttimeTypeMap[$programStarttimeType]);
        } else {
            $s = $this->Translate('Unknown program starttime type') . ' ' . $programStarttimeType;
        }
        return $s;
    }

    private function ProgramStarttimeTypeAsOptions()
    {
        $maps = $this->ProgramStarttimeTypeMapping();
        $opts = [];
        foreach ($maps as $u => $e) {
            $opts[] = [
                'caption' => $e,
                'value'   => $u,
            ];
        }
        return $opts;
    }

    private function LogGroupByMapping(): array
    {
        return [
            self::$LOG_GROUPBY_NONE    => 'None',
            self::$LOG_GROUPBY_DATE    => 'Date',
            self::$LOG_GROUPBY_SID     => 'Station ID',
            self::$LOG_GROUPBY_SNAME   => 'Station name',
        ];
    }

    private function LogGroupByAsOptions()
    {
        $maps = $this->LogGroupByMapping();
        $opts = [];
        foreach ($maps as $u => $e) {
            $opts[] = [
                'caption' => $e,
                'value'   => $u,
            ];
        }
        return $opts;
    }

    private function WeatherReasonMapping(): array
    {
        return [
            self::$WEATHER_REASON_OK             => 'last update successful',
            self::$WEATHER_REASON_PENDING        => 'no update yet',
            self::$WEATHER_REASON_NETWORK_DOWN   => 'no network connection',
            self::$WEATHER_REASON_LOW_MEMORY     => 'free heap too low',
            self::$WEATHER_REASON_NO_URL         => 'weather server not configured',
            self::$WEATHER_REASON_CONNECT_FAILED => 'could not connect',
            self::$WEATHER_REASON_TIMEOUT        => 'request timed out',
            self::$WEATHER_REASON_EMPTY_RESPONSE => 'empty response',
            self::$WEATHER_REASON_NO_RESPONSE    => 'no/invalid data',
            self::$WEATHER_REASON_SERVER_ERROR   => 'got error code',
            self::$WEATHER_REASON_STALE          => 'cached data is stale',
            self::$WEATHER_REASON_DNS_FAILED     => 'hostname could not be resolved',
        ];
    }

    private function WeatherReason2String($weatherReason)
    {
        $weatherReasonMap = $this->WeatherReasonMapping();
        if (isset($weatherReasonMap[$weatherReason])) {
            $s = $this->Translate($weatherReasonMap[$weatherReason]);
        } else {
            $s = $this->Translate('Unknown weather reason') . ' ' . $weatherReason;
        }
        return $s;
    }

    private function WeatherStatusMapping(): array
    {
        return [
            self::$WEATHER_STATUS_OK                            => 'Ok',
            self::$WEATHER_STATUS_REQUEST_NOT_RECEIVED          => 'Request not received',
            self::$WEATHER_STATUS_CANNOT_CONNECT                => 'Cannot connect to weather server',
            self::$WEATHER_STATUS_REQUEST_TIMEOUT               => 'Request timed out',
            self::$WEATHER_STATUS_EMPTY                         => 'Received empty return',
            self::$WEATHER_STATUS_BAD_DATA                      => 'Problem with the weather information',
            self::$WEATHER_STATUS_INSUFFICIENT_DATA             => 'No 24 hour period available',
            self::$WEATHER_STATUS_MISSING_FIELD                 => 'Missing field in weather data',
            self::$WEATHER_STATUS_API_ERROR                     => 'API error',
            self::$WEATHER_STATUS_LOCATION_ERROR                => 'Location not resolved',
            self::$WEATHER_STATUS_LOCATION_SERVICE_API_ERROR    => 'Error resolving location',
            self::$WEATHER_STATUS_NO_LOCATION_FOUND             => 'Location not found',
            self::$WEATHER_STATUS_INVALID_LOCATON_FORMAT        => 'Location format error',
            self::$WEATHER_STATUS_PWS_ERROR                     => 'PWS error',
            self::$WEATHER_STATUS_INVALID_PWS_ID                => 'Invalid PWS ID',
            self::$WEATHER_STATUS_INVALID_PWS_API_KEY           => 'Invalid PWS API key',
            self::$WEATHER_STATUS_PWS_AUTH_ERROR                => 'PWS authentication error',
            self::$WEATHER_STATUS_PWS_NOT_SUPPORTED             => 'PWS data missing',
            self::$WEATHER_STATUS_PWS_NOT_PROVIDED              => 'PWS not provided',
            self::$WEATHER_STATUS_ADJUSTMENT_METHOD_ERROR       => 'Error in adjustment or watering restrictions',
            self::$WEATHER_STATUS_ADJUSTMENT_METHOD_UNSUPPORTED => 'Adjustment incompatible with weather service',
            self::$WEATHER_STATUS_ADJUSTMENT_METHOD_INVALID     => 'Invalid adjustment method',
            self::$WEATHER_STATUS_ADJUSTMENT_OPTION_ERROR       => 'Error in adjustment options',
            self::$WEATHER_STATUS_ADJUSTMENT_OPTION_MALFORMED   => 'Malformed adjustment option',
            self::$WEATHER_STATUS_ADJUSTMENT_OPTION_MISSING     => 'Adjustment option missing',
            self::$WEATHER_STATUS_UNEXPECTED_ERROR              => 'Unexpected error',
        ];
    }

    private function WeatherStatus2String($weatherStatus)
    {
        $weatherStatusMap = $this->WeatherStatusMapping();
        if (isset($weatherStatusMap[$weatherStatus])) {
            $s = $this->Translate($weatherStatusMap[$weatherStatus]);
        } else {
            $s = $this->Translate('Unknown weather status') . ' ' . $weatherStatus;
        }
        return $s;
    }
}
