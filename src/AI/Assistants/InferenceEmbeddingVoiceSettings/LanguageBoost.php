<?php

declare(strict_types=1);

namespace Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings;

/**
 * Language hint for speech synthesis. Default is null (no hint). Set to `auto` for automatic language detection. Used by Telnyx Ultra (`Telnyx.Ultra.*`), Telnyx Qwen3TTS (`Telnyx.Qwen3TTS.*`) and MiniMax (`Minimax.*`) voices. The accepted values depend on the voice, and a value the voice does not support is rejected with a `400`. Telnyx Ultra accepts every listed value except `Afrikaans`, `Catalan`, `Chinese,Yue`, `Filipino`, `Nynorsk`, `Persian` and `Slovenian`; `Georgian`, `Kannada`, `Malayalam` and `Tagalog` are accepted only for Telnyx Ultra. Telnyx Qwen3TTS accepts `auto`, `Chinese`, `English`, `French`, `German`, `Italian`, `Japanese`, `Korean`, `Portuguese`, `Russian` and `Spanish`. MiniMax accepts every listed value except `Bengali`, `Georgian`, `Gujarati`, `Kannada`, `Malayalam`, `Marathi`, `Māori`, `Punjabi`, `Tagalog` and `Telugu`. For any other voice, the API accepts every listed value except the four that are Telnyx Ultra only; whether the hint has an effect depends on the voice provider. Supports dynamic variable templates like `{{caller_language}}`, resolved from the assistant's dynamic variables at fetch time.
 */
enum LanguageBoost: string
{
    case AUTO = 'auto';

    case CHINESE = 'Chinese';

    case CHINESE_YUE = 'Chinese,Yue';

    case ENGLISH = 'English';

    case ARABIC = 'Arabic';

    case RUSSIAN = 'Russian';

    case SPANISH = 'Spanish';

    case FRENCH = 'French';

    case PORTUGUESE = 'Portuguese';

    case GERMAN = 'German';

    case TURKISH = 'Turkish';

    case DUTCH = 'Dutch';

    case UKRAINIAN = 'Ukrainian';

    case VIETNAMESE = 'Vietnamese';

    case INDONESIAN = 'Indonesian';

    case JAPANESE = 'Japanese';

    case ITALIAN = 'Italian';

    case KOREAN = 'Korean';

    case THAI = 'Thai';

    case POLISH = 'Polish';

    case ROMANIAN = 'Romanian';

    case GREEK = 'Greek';

    case CZECH = 'Czech';

    case FINNISH = 'Finnish';

    case HINDI = 'Hindi';

    case BULGARIAN = 'Bulgarian';

    case DANISH = 'Danish';

    case HEBREW = 'Hebrew';

    case MALAY = 'Malay';

    case PERSIAN = 'Persian';

    case SLOVAK = 'Slovak';

    case SWEDISH = 'Swedish';

    case CROATIAN = 'Croatian';

    case FILIPINO = 'Filipino';

    case HUNGARIAN = 'Hungarian';

    case NORWEGIAN = 'Norwegian';

    case SLOVENIAN = 'Slovenian';

    case CATALAN = 'Catalan';

    case NYNORSK = 'Nynorsk';

    case TAMIL = 'Tamil';

    case AFRIKAANS = 'Afrikaans';

    case BENGALI = 'Bengali';

    case GEORGIAN = 'Georgian';

    case GUJARATI = 'Gujarati';

    case KANNADA = 'Kannada';

    case MALAYALAM = 'Malayalam';

    case MARATHI = 'Marathi';

    case M_ORI = 'Māori';

    case PUNJABI = 'Punjabi';

    case TAGALOG = 'Tagalog';

    case TELUGU = 'Telugu';
}
