<?php

declare(strict_types=1);

namespace Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\LanguageVoice;

/**
 * Language boost for the entry's voice. The accepted values depend on the entry's voice (the common set below is the superset; the API rejects a value the entry's voice does not accept). Set to `auto` for automatic language detection. Dynamic variable templates are only supported on the assistant-level `voice_settings.language_boost`, not on an entry.
 */
enum LanguageBoost: string
{
    case AUTO = 'auto';

    case AFRIKAANS = 'Afrikaans';

    case ARABIC = 'Arabic';

    case BENGALI = 'Bengali';

    case BULGARIAN = 'Bulgarian';

    case CATALAN = 'Catalan';

    case CHINESE = 'Chinese';

    case CHINESE_YUE = 'Chinese,Yue';

    case CROATIAN = 'Croatian';

    case CZECH = 'Czech';

    case DANISH = 'Danish';

    case DUTCH = 'Dutch';

    case ENGLISH = 'English';

    case FILIPINO = 'Filipino';

    case FINNISH = 'Finnish';

    case FRENCH = 'French';

    case GEORGIAN = 'Georgian';

    case GERMAN = 'German';

    case GREEK = 'Greek';

    case GUJARATI = 'Gujarati';

    case HEBREW = 'Hebrew';

    case HINDI = 'Hindi';

    case HUNGARIAN = 'Hungarian';

    case INDONESIAN = 'Indonesian';

    case ITALIAN = 'Italian';

    case JAPANESE = 'Japanese';

    case KANNADA = 'Kannada';

    case KOREAN = 'Korean';

    case MALAY = 'Malay';

    case MALAYALAM = 'Malayalam';

    case MARATHI = 'Marathi';

    case M_ORI = 'Māori';

    case NORWEGIAN = 'Norwegian';

    case NYNORSK = 'Nynorsk';

    case PERSIAN = 'Persian';

    case POLISH = 'Polish';

    case PORTUGUESE = 'Portuguese';

    case PUNJABI = 'Punjabi';

    case ROMANIAN = 'Romanian';

    case RUSSIAN = 'Russian';

    case SLOVAK = 'Slovak';

    case SLOVENIAN = 'Slovenian';

    case SPANISH = 'Spanish';

    case SWEDISH = 'Swedish';

    case TAGALOG = 'Tagalog';

    case TAMIL = 'Tamil';

    case TELUGU = 'Telugu';

    case THAI = 'Thai';

    case TURKISH = 'Turkish';

    case UKRAINIAN = 'Ukrainian';

    case VIETNAMESE = 'Vietnamese';
}
